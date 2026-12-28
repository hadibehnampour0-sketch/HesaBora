<?php

namespace App\Console\Commands;

use App\Enums\ChequeType;
use App\Models\Cheque;
use App\Models\Company;
use App\Services\Sms\SmsService;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;

class SendChequeDueRemindersCommand extends Command
{
    protected $signature = 'dakhl:send-cheque-reminders {--days=3 : Days threshold ahead of due date}';

    protected $description = 'Send automatic SMS reminders for upcoming cheque due dates';

    public function handle(SmsService $smsService): int
    {
        $days = (int) $this->option('days');
        $targetDate = Carbon::today()->addDays($days)->toDateString();
        $today = Carbon::today()->toDateString();

        $this->info("Scanning cheques due between {$today} and {$targetDate}...");

        $companies = Company::withoutGlobalScopes()->get();
        $totalSent = 0;

        foreach ($companies as $company) {
            $previousCompanyId = config('active-company-id');
            config(['active-company-id' => $company->id]);

            try {
                $cheques = Cheque::withoutGlobalScopes()
                    ->where('company_id', $company->id)
                    ->whereIn('status', [ChequeType::REGISTERED, ChequeType::ISSUED, ChequeType::DEPOSITED])
                    ->whereBetween('due_date', [$today, $targetDate])
                    ->whereHas('customer')
                    ->with('customer')
                    ->get();

                foreach ($cheques as $cheque) {
                    $recipientPhone = $cheque->customer?->mobile ?: $cheque->customer?->phone;
                    if (! $recipientPhone) {
                        continue;
                    }

                    $dedupKey = "cheque_due_reminder:{$cheque->id}:{$today}";
                    if (! Cache::add($dedupKey, true, now()->addDays(2))) {
                        continue;
                    }

                    $tokens = [
                        'customer_name' => $cheque->customer->name,
                        'cheque_number' => $cheque->cheque_number ?? $cheque->serial ?? '',
                        'sayad_number' => $cheque->sayad_number ?? '',
                        'amount' => (string) $cheque->amount,
                        'due_date' => $cheque->due_date?->format('Y/m/d') ?? '',
                    ];

                    $log = $smsService->sendEventSms('cheque_due', $recipientPhone, $tokens, $company->id);
                    if ($log) {
                        $totalSent++;
                    }
                }
            } finally {
                config(['active-company-id' => $previousCompanyId]);
            }
        }

        $this->info("Successfully enqueued {$totalSent} cheque reminder SMS messages.");

        return Command::SUCCESS;
    }
}
