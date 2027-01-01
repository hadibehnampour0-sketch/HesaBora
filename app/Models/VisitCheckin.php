<?php

namespace App\Models;

use App\Models\Scopes\FiscalYearScope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VisitCheckin extends Model
{
    protected $fillable = [
        'company_id',
        'user_id',
        'visit_plan_id',
        'customer_id',
        'status',
        'reason',
        'notes',
        'latitude',
        'longitude',
        'photo_path',
        'checked_in_at',
        'checked_out_at',
    ];

    protected $casts = [
        'latitude' => 'float',
        'longitude' => 'float',
        'checked_in_at' => 'datetime',
        'checked_out_at' => 'datetime',
    ];

    public static function booted(): void
    {
        static::addGlobalScope(new FiscalYearScope);

        static::creating(function (self $checkin) {
            $checkin->company_id ??= getActiveCompany();
            $checkin->checked_in_at ??= now();
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function visitPlan(): BelongsTo
    {
        return $this->belongsTo(VisitPlan::class);
    }
}
