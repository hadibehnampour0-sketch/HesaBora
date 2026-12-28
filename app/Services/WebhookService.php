<?php

namespace App\Services;

use App\Jobs\DeliverWebhookJob;
use App\Models\Webhook;
use App\Models\WebhookDelivery;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * P6 (API v1 Platform). Pure additive notification layer -- dispatching an
 * event here never affects the outcome of whatever domain action triggered
 * it (invoice approval, cheque transition, etc.); a webhook endpoint being
 * down or slow never blocks or fails the underlying request, since
 * delivery always happens through a queued job.
 */
class WebhookService
{
    public static function assertSafeUrl(string $url): void
    {
        $parts = parse_url($url);
        $scheme = strtolower((string) ($parts['scheme'] ?? ''));
        $host = strtolower((string) ($parts['host'] ?? ''));

        if (! in_array($scheme, ['http', 'https'], true) || $host === '') {
            throw ValidationException::withMessages([
                'url' => [__('Webhook URL must use http or https and contain a valid host.')],
            ]);
        }

        if (in_array($host, ['localhost', '127.0.0.1', '::1', '0.0.0.0'], true)
            || str_ends_with($host, '.local')
            || str_ends_with($host, '.internal')) {
            throw ValidationException::withMessages([
                'url' => [__('Webhook URL cannot target localhost or internal addresses.')],
            ]);
        }

        $ip = filter_var($host, FILTER_VALIDATE_IP) ? $host : gethostbyname($host);
        if (filter_var($ip, FILTER_VALIDATE_IP)) {
            $isPublic = filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) !== false;
            if (! $isPublic) {
                throw ValidationException::withMessages([
                    'url' => [__('Webhook URL cannot resolve to a private or reserved IP address.')],
                ]);
            }
        }
    }

    public function register(int $companyId, string $url, array $eventTypes, int $createdBy): Webhook
    {
        self::assertSafeUrl($url);

        return Webhook::create([
            'company_id' => $companyId,
            'url' => $url,
            'secret' => Str::random(40),
            'event_types' => $eventTypes,
            'is_active' => true,
            'created_by' => $createdBy,
        ]);
    }

    public function deactivate(Webhook $webhook): void
    {
        $webhook->update(['is_active' => false]);
    }

    /**
     * Fan out one domain event to every active webhook in the given
     * company subscribed to it. Each match gets its own WebhookDelivery
     * row and its own queued delivery attempt.
     */
    public function dispatchEvent(string $eventType, array $payload, int $companyId): void
    {
        $webhooks = Webhook::withoutGlobalScopes()
            ->where('company_id', $companyId)
            ->where('is_active', true)
            ->get()
            ->filter(fn (Webhook $webhook) => in_array($eventType, $webhook->event_types, true));

        foreach ($webhooks as $webhook) {
            $delivery = WebhookDelivery::create([
                'webhook_id' => $webhook->id,
                'event_type' => $eventType,
                'payload' => $payload,
                'status' => 'pending',
                'attempt_count' => 0,
            ]);

            DeliverWebhookJob::dispatch($delivery->id);
        }
    }

    public static function signature(string $secret, string $body): string
    {
        return hash_hmac('sha256', $body, $secret);
    }
}
