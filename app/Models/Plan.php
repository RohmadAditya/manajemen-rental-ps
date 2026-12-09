<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Stancl\Tenancy\Database\Concerns\CentralConnection;

class Plan extends Model
{
    use CentralConnection;

    protected $fillable = [
        'name',
        'slug',
        'billing_cycle',
        'price',
        'max_branches',
        'max_units',
        'max_operators',
        'allow_custom_domain',
        'allow_tv_control',
        'include_addons',
        'is_active',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'allow_custom_domain' => 'boolean',
        'allow_tv_control' => 'boolean',
        'include_addons' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function tenants(): HasMany
    {
        return $this->hasMany(Tenant::class);
    }
}
