<?php

namespace Tests\Feature;

use App\Models\PortalOrder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PortalOrderPaymentTest extends TestCase
{
    use RefreshDatabase;

    public function test_submit_order_returns_payment_url_and_persists_pending_order(): void
    {
        $response = $this->postJson(route('order.submit'), [
            'plan' => 'basic',
            'customer_name' => 'علی رضایی',
            'phone' => '09123456789',
            'company_name' => 'بازرگانی رضایی',
        ]);

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonStructure(['order_reference', 'payment_url', 'total_price_formatted']);

        $orderRef = $response->json('order_reference');
        $this->assertDatabaseHas('portal_orders', [
            'order_reference' => $orderRef,
            'status' => 'pending',
        ]);
    }

    public function test_pay_order_shows_pending_gateway_when_merchant_id_is_missing(): void
    {
        config(['services.zarinpal.merchant_id' => null]);

        $order = PortalOrder::create([
            'order_reference' => 'DK-ORD-TEST-001',
            'plan' => 'basic',
            'customer_name' => 'تست',
            'phone' => '09120000000',
            'total_price' => 7800000,
            'status' => 'pending',
        ]);

        $response = $this->get(route('order.pay', ['orderReference' => $order->order_reference]));
        $response->assertOk()
            ->assertSee('درگاه پرداخت آنلاین در حال فعال‌سازی است');

        $this->assertEquals('pending', $order->fresh()->status);
    }

    public function test_pay_order_and_callback_verify_successfully_with_zarinpal(): void
    {
        config([
            'services.zarinpal.merchant_id' => '11111111-1111-1111-1111-111111111111',
            'services.zarinpal.sandbox' => true,
            'services.zarinpal.currency' => 'IRT',
        ]);

        $order = PortalOrder::create([
            'order_reference' => 'DK-ORD-TEST-002',
            'plan' => 'basic',
            'customer_name' => 'کاربر تست',
            'phone' => '09121112233',
            'total_price' => 7800000,
            'status' => 'pending',
        ]);

        Http::fake([
            'sandbox.zarinpal.com/pg/v4/payment/request.json' => Http::response([
                'data' => [
                    'code' => 100,
                    'authority' => 'A00000000000000000000000000000012345',
                ],
            ], 200),
            'sandbox.zarinpal.com/pg/v4/payment/verify.json' => Http::response([
                'data' => [
                    'code' => 100,
                    'ref_id' => 987654321,
                ],
            ], 200),
        ]);

        $payResp = $this->get(route('order.pay', ['orderReference' => $order->order_reference]));
        $payResp->assertRedirect('https://sandbox.zarinpal.com/pg/StartPay/A00000000000000000000000000000012345');

        $this->assertDatabaseHas('portal_orders', [
            'id' => $order->id,
            'payment_method' => 'zarinpal',
            'payment_reference' => 'A00000000000000000000000000000012345',
        ]);

        $cbResp = $this->get(route('order.callback', [
            'orderReference' => $order->order_reference,
            'Status' => 'OK',
            'Authority' => 'A00000000000000000000000000000012345',
        ]));

        $cbResp->assertOk()
            ->assertSee('پرداخت با موفقیت انجام شد')
            ->assertSee('987654321');

        $this->assertDatabaseHas('portal_orders', [
            'id' => $order->id,
            'status' => 'paid',
            'payment_reference' => '987654321',
        ]);
    }

    public function test_callback_with_nok_status_does_not_mark_order_paid(): void
    {
        config(['services.zarinpal.merchant_id' => '11111111-1111-1111-1111-111111111111']);

        $order = PortalOrder::create([
            'order_reference' => 'DK-ORD-TEST-003',
            'plan' => 'basic',
            'customer_name' => 'کاربر تست',
            'phone' => '09121112233',
            'total_price' => 7800000,
            'status' => 'pending',
        ]);

        $cbResp = $this->get(route('order.callback', [
            'orderReference' => $order->order_reference,
            'Status' => 'NOK',
            'Authority' => 'A00000000000000000000000000000099999',
        ]));

        $cbResp->assertOk()
            ->assertSee('پرداخت لغو شد یا ناموفق بود');

        $this->assertEquals('pending', $order->fresh()->status);
    }

    public function test_new_landing_page_and_sitemap_render_cleanly(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('نپتون')
            ->assertSee('شروع رایگان آنلاین')
            ->assertSee('application/ld+json')
            ->assertDontSee('chart.umd.min.js');

        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
            ->assertSee('<urlset', false);
    }

    public function test_portal_tour_brochure_and_episodes_serve_without_external_cdns(): void
    {
        foreach (['/pricing', '/tour', '/video-tour', '/brochure', '/teaser', '/episode-01', '/episode-02', '/episode-03', '/episode-04'] as $path) {
            $resp = $this->get($path);
            $resp->assertOk()
                ->assertDontSee('cdn.tailwindcss.com')
                ->assertDontSee('cdn.jsdelivr.net')
                ->assertDontSee('neptune-erp.vercel.app');
        }
    }
}
