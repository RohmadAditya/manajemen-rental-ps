<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Stancl\Tenancy\Database\Concerns\CentralConnection;

class TenantAddon extends Model
{
    use CentralConnection;

    protected $fillable = [
        'tenant_id',
        'addon_id',
        'is_included_in_plan',
        'status',
        'auto_renew',
        'starts_at',
        'expires_at',
    ];

    protected $casts = [
        'is_included_in_plan' => 'boolean',
        'auto_renew' => 'boolean',
        'starts_at' => 'datetime',
        'expires_at' => 'datetime',
    ];

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function addon(): BelongsTo
    {
        return $this->belongsTo(Addon::class);
    }
}
