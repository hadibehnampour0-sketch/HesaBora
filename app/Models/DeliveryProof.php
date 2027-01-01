<?php

namespace App\Models;

use App\Models\Scopes\FiscalYearScope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DeliveryProof extends Model
{
    protected $fillable = [
        'company_id',
        'user_id',
        'invoice_id',
        'customer_id',
        'recipient_name',
        'signature_path',
        'photo_path',
        'latitude',
        'longitude',
        'notes',
        'delivered_at',
    ];

    protected $casts = [
        'latitude' => 'float',
        'longitude' => 'float',
        'delivered_at' => 'datetime',
    ];

    public static function booted(): void
    {
        static::addGlobalScope(new FiscalYearScope);

        static::creating(function (self $proof) {
            $proof->company_id ??= getActiveCompany();
            $proof->delivered_at ??= now();
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }
}
