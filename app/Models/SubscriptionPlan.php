<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SubscriptionPlan extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name', 'slug', 'description', 'monthly_price', 'yearly_price',
        'trial_days', 'storage_limit', 'user_limit', 'branch_limit',
        'invoice_limit', 'api_limit', 'features', 'is_active', 'is_custom', 'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'features' => 'array',
            'is_active' => 'boolean',
            'is_custom' => 'boolean',
            'monthly_price' => 'decimal:2',
            'yearly_price' => 'decimal:2',
        ];
    }

    public function companies()
    {
        return $this->hasMany(Company::class);
    }

    public function subscriptions()
    {
        return $this->hasMany(Subscription::class);
    }

    public function getStorageLimitFormattedAttribute(): string
    {
        $bytes = $this->storage_limit;
        if ($bytes >= 1073741824) return round($bytes / 1073741824, 1) . ' GB';
        if ($bytes >= 1048576) return round($bytes / 1048576, 1) . ' MB';
        return round($bytes / 1024, 1) . ' KB';
    }

    public function getPriceForCycleAttribute(): float
    {
        return request('cycle', 'monthly') === 'yearly' ? $this->yearly_price : $this->monthly_price;
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
