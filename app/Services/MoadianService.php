<?php

namespace App\Services;

use App\DTO\InvoiceStatusDecision;
use App\Enums\CustomerType;
use App\Enums\InvoiceType;
use App\Enums\MoadianStatus;
use App\Models\Company;
use App\Models\Invoice;
use App\Support\Moadian\Facades\Moadian;
use App\Support\Moadian\InvoiceHeader;
use App\Support\Moadian\InvoiceItem;
use App\Support\Moadian\MoadianInvoice;
use App\Support\Moadian\Payment;
use Illuminate\Support\Carbon;

class MoadianService
{
    private string $moadian_username;

    private string $taxID;

    private InvoiceHeader $header;

    private Invoice $invoice;

    public MoadianInvoice $moadianInvoice;

    public function sendInvoice(Invoice $invoice): bool
    {
        $company = Company::find(getActiveCompany());

        $this->moadian_username = $company->moadian_username;
        $this->taxID = $company->tax_id;

        $this->moadianData($invoice);

        $privateKey = $company->decryptedPrivateKey();
        $certificate = $company->decryptedCertificate();

        $info = [];
        $sentInvoiceToMoadianWithSuccess = true;

        try {
            $info = Moadian::for($privateKey, $certificate, $this->moadian_username)->sendInvoice($this->moadianInvoice);
            $info = $info->getBody();
            $info = $info['result'][0] ?? $info;
        } catch (\Exception $e) {
            $sentInvoiceToMoadianWithSuccess = false;
            $info = ['status' => 'FAILED', 'error' => $e->getMessage()];
        }

        $invoice->moadianHistories()->create(['data' => $info]);
        $invoice->update(['taxID' => $this->header->taxid]);

        return $sentInvoiceToMoadianWithSuccess;
    }

    public function validateSendMoadian(Invoice $invoice): InvoiceStatusDecision
    {
        $decision = new InvoiceStatusDecision;

        if (! $invoice->status->isApprovedOrSettled()) {
            $decision->addMessage('error', __('Cannot send an unapproved invoice to moadian.'));
        }

        if (! in_array($invoice->invoice_type, [InvoiceType::SELL, InvoiceType::RETURN_SELL, InvoiceType::VOID])) {
            $decision->addMessage('error', __('Cannot send a buy or return buy invoice to moadian.'));
        }

        $company = Company::find(getActiveCompany());

        if (! $company || ! $company->moadian_username || ! $company->tax_id || ! $company->decryptedPrivateKey() || ! $company->decryptedCertificate()) {
            $decision->addMessage('error', __('Moadian credentials are not fully configured. Please set the username, tax ID, certificate and private key in company settings.'));
        }

        $hasMoadianSuccess = $invoice->moadianHistories->contains(
            fn ($history) => MoadianStatus::fromData($history->data['status'] ?? null)?->isSuccess() ?? false
        );

        if ($hasMoadianSuccess) {
            $decision->addMessage('error', __('Cannot send an invoice to moadian that already has successful status from moadian.'));
        }

        if ($invoice->invoice_type === InvoiceType::VOID) {
            $originalInvoice = $invoice->voidedInvoice;
            $originalHasMoadianSuccess = $originalInvoice?->moadianHistories->contains(
                fn ($history) => MoadianStatus::fromData($history->data['status'] ?? null)?->isSuccess() ?? false
            ) ?? false;

            if (! $originalHasMoadianSuccess) {
                $decision->addMessage('error', __('The original invoice must be sent successfully to Moadian before sending its void invoice.'));
            }
        }

        foreach ($invoice->items as $item) {
            if (! $item->itemable->sstid) {
                $decision->addMessage('error', __('All invoice items must have a valid SSTID.'));
            }
        }

        return $decision;
    }

    public function moadianStatus(string $referenceNumber, Invoice $invoice): array
    {
        $company = Company::find(getActiveCompany());

        $privateKey = $company->decryptedPrivateKey();
        $certificate = $company->decryptedCertificate();

        try {
            $response = Moadian::for($privateKey, $certificate, $company->moadian_username)
                ->inquiryByReferenceNumbers($referenceNumber);
            $statusData = $response->getBody()[0] ?? [];
        } catch (\Exception $e) {
            $statusData = ['status' => 'FAILED', 'error' => $e->getMessage()];
        }

        $invoice->moadianHistories()->create(['data' => $statusData]);

        return $statusData;
    }

    private function moadianData(Invoice $invoice): void
    {
        $this->invoice = $invoice;

        $this->header = $this->moadianHeader();
        $this->moadianInvoice = new MoadianInvoice($this->header);

        $this->moadianInvoiceItems();
        $this->moadianInvoicePayments();
    }

    private function voidInvoice(): bool
    {
        if (! $this->invoice->returned_invoice_id) {
            return false;
        }

        $refInvoice = Invoice::with('items')->find($this->invoice->returned_invoice_id);

        if (! $refInvoice || $this->invoice->items->isEmpty()) {
            return false;
        }

        $refQuantities = $refInvoice->items->groupBy(fn ($item) => $item->itemable_type.'_'.$item->itemable_id)->map->sum('quantity');
        $currentQuantities = $this->invoice->items->groupBy(fn ($item) => $item->itemable_type.'_'.$item->itemable_id)->map->sum('quantity');

        return $refQuantities->toArray() == $currentQuantities->toArray();
    }

    private function moadianHeader(): InvoiceHeader
    {
        $timestamp = Carbon::parse($this->invoice->date)->timestamp * 1000;

        $header = new InvoiceHeader($this->moadian_username);
        $header->setTaxID(Carbon::parse($this->invoice->date), $this->invoice->number);

        if ($this->invoice->invoice_type === InvoiceType::SELL) {
            $header->ins = 1;
            $header->inty = match ($this->invoice->customer->type) {
                CustomerType::INDIVIDUAL => $this->invoice->customer->ecnmcs_code ? 1 : 2,
                CustomerType::LEGAL_ENTITY => 1,
                CustomerType::CIVIL_PARTNERSHIP => null,
                CustomerType::FOREIGN_NATIONAL => null,
            };
        } elseif ($this->invoice->invoice_type === InvoiceType::RETURN_SELL) {
            $isVoid = $this->voidInvoice();
            $refInvoice = Invoice::find($this->invoice->returned_invoice_id);

            $header->irtaxid = $refInvoice?->taxID;
            $header->ins = $isVoid ? 3 : 4;
            $header->inty = match ($this->invoice->customer->type) {
                CustomerType::INDIVIDUAL => $this->invoice->customer->ecnmcs_code ? 1 : 2,
                CustomerType::LEGAL_ENTITY => 1,
                CustomerType::CIVIL_PARTNERSHIP => null,
                CustomerType::FOREIGN_NATIONAL => null,
            };
        } elseif ($this->invoice->invoice_type === InvoiceType::VOID) {
            $refInvoice = Invoice::find($this->invoice->returned_invoice_id);

            $header->irtaxid = $refInvoice?->taxID;
            $header->ins = 3;
            $header->inty = match ($this->invoice->customer->type) {
                CustomerType::INDIVIDUAL => $this->invoice->customer->ecnmcs_code ? 1 : 2,
                CustomerType::LEGAL_ENTITY => 1,
                CustomerType::CIVIL_PARTNERSHIP => null,
                CustomerType::FOREIGN_NATIONAL => null,
            };
        }

        $header->indatim = $timestamp;
        $header->indati2m = $timestamp;
        $header->inp = 1;
        $header->tins = $this->taxID;
        $header->tob = match ($this->invoice->customer->type) {
            CustomerType::INDIVIDUAL => 1,
            CustomerType::LEGAL_ENTITY => 2,
            CustomerType::CIVIL_PARTNERSHIP => 3,
            CustomerType::FOREIGN_NATIONAL => 4,
        };
        $header->bid = $this->invoice->customer->personal_code;
        $header->tinb = $this->invoice->customer->ecnmcs_code;
        $header->bpc = $this->invoice->customer->postal_code;

        $totalPrdis = 0;
        $totalDis = 0;
        $totalVat = 0;
        foreach ($this->invoice->items as $item) {
            $linePrdis = (int) round((float) $item->unit_price * (float) $item->quantity);
            $lineDis = (int) round((float) ($item->unit_discount ?? 0));
            $totalPrdis += $linePrdis;
            $totalDis += $lineDis;
            $totalVat += (int) round((float) ($item->vat ?? 0));
        }
        $subtraction = (int) round((float) ($this->invoice->subtraction ?? 0));
        $totalDis += $subtraction;
        $totalAdis = max(0, $totalPrdis - $totalDis);
        $amount = $totalAdis + $totalVat;
        $paidAmount = (int) round((float) $this->invoice->payments->sum('amount'));

        $header->tprdis = $totalPrdis;
        $header->tdis = $totalDis;
        $header->tadis = $totalAdis;
        $header->tvam = $totalVat;
        $header->todam = 0;
        $header->tbill = $amount;
        if ($paidAmount <= 0 && $this->invoice->payments->isNotEmpty()) {
            $header->setm = 1;
            $header->cap = $amount;
        } elseif ($paidAmount >= $amount || $this->invoice->payments->isEmpty()) {
            $header->setm = 1;
            $header->cap = $amount;
        } else {
            $header->setm = 3;
            $header->cap = $paidAmount;
        }

        return $header;
    }

    private function moadianInvoiceItems(): void
    {
        foreach ($this->invoice->items as $item) {
            $prdis = (int) round((float) $item->unit_price * (float) $item->quantity);
            $dis = (int) round((float) ($item->unit_discount ?? 0));
            $amountAfterDiscount = max(0, $prdis - $dis);
            $vam = (int) round((float) ($item->vat ?? 0));

            $body = new InvoiceItem;
            $body->sstid = $item->itemable->sstid;
            $body->sstt = $item->itemable->name;
            $body->am = $item->quantity;
            $body->fee = (int) round((float) $item->unit_price);
            $body->prdis = $prdis;
            $body->dis = $dis;
            $body->adis = $amountAfterDiscount;
            $body->vra = $amountAfterDiscount > 0 ? round(($vam / $amountAfterDiscount) * 100, 2) : 0.0;
            $body->vam = $vam;
            $body->tsstam = $amountAfterDiscount + $vam;
            $this->moadianInvoice->addItem($body);
        }
    }

    private function moadianInvoicePayments(): void
    {
        foreach ($this->invoice->payments as $payment) {
            $moadianInvoicePayment = new Payment;
            $moadianInvoicePayment->trn = $payment->reference_number;
            $moadianInvoicePayment->pdt = Carbon::parse($payment->date)->timestamp * 1000;
            $this->moadianInvoice->addPayment($moadianInvoicePayment);
        }
    }
}
