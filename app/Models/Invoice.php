<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Stancl\Tenancy\Database\Concerns\CentralConnection;

class Invoice extends Model
{
    use CentralConnection;

    protected $fillable = [
        'invoice_number',
        'tenant_id',
        'plan_id',
        'invoice_type',
        'amount',
        'status',
        'payment_gateway',
        'payment_method',
        'external_reference',
        'checkout_url',
        'payload_items',
        'paid_at',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'payload_items' => 'array',
        'paid_at' => 'datetime',
    ];

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function plan(): BelongsTo
    {
        return $this->belongsTo(Plan::class);
    }
}
