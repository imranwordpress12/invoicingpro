<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Company extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;

    protected $guard = 'company';

    protected $fillable = [
        'subscription_plan_id', 'name', 'slug', 'email', 'phone', 'password',
        'profile_image', 'logo', 'business_name', 'business_type', 'tax_number',
        'registration_number', 'address', 'city', 'state', 'country', 'postal_code',
        'website', 'description', 'owner_name', 'owner_email', 'owner_phone',
        'status', 'billing_cycle', 'trial_ends_at', 'subscription_starts_at',
        'subscription_ends_at', 'next_billing_date', 'suspended_at', 'suspension_reason',
        'fbr_secret_key', 'fbr_token_id', 'fbr_ntn_number', 'fbr_id_card',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'trial_ends_at' => 'datetime',
            'subscription_starts_at' => 'datetime',
            'subscription_ends_at' => 'datetime',
            'next_billing_date' => 'datetime',
            'suspended_at' => 'datetime',
            'fbr_secret_key' => 'encrypted',
        ];
    }

    // ─── Relationships ────────────────────────────────────────────────────────

    public function subscriptionPlan()
    {
        return $this->belongsTo(SubscriptionPlan::class);
    }

    public function subscriptions()
    {
        return $this->hasMany(Subscription::class);
    }

    public function activeSubscription()
    {
        return $this->hasOne(Subscription::class)->where('status', 'active')->latest();
    }

    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function customers()
    {
        return $this->hasMany(Customer::class);
    }

    public function items()
    {
        return $this->hasMany(Item::class);
    }

    public function salesInvoices()
    {
        return $this->hasMany(SalesInvoice::class);
    }

    public function roles()
    {
        return $this->belongsToMany(Role::class, 'user_roles');
    }

    public function auditLogs()
    {
        return $this->morphMany(AuditLog::class, 'actor');
    }

    public function notifications()
    {
        return $this->morphMany(AppNotification::class, 'notifiable');
    }

    public function unreadNotifications()
    {
        return $this->notifications()->whereNull('read_at');
    }

    // ─── Status Helpers ───────────────────────────────────────────────────────

    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    public function isSuspended(): bool
    {
        return $this->status === 'suspended';
    }

    public function isOnTrial(): bool
    {
        return $this->status === 'trial' && $this->trial_ends_at && $this->trial_ends_at->isFuture();
    }

    public function isTrialExpired(): bool
    {
        return $this->status === 'trial' && $this->trial_ends_at && $this->trial_ends_at->isPast();
    }

    public function isPaymentDue(): bool
    {
        return in_array($this->status, ['payment_due', 'grace_period']);
    }

    public function canAccessOperationalFeatures(): bool
    {
        return in_array($this->status, ['trial', 'active']);
    }

    public function hasPermission(string $slug): bool
    {
        return $this->roles()->whereHas('permissions', fn ($q) => $q->where('slug', $slug))->exists();
    }

    public function hasRole(string $slug): bool
    {
        return $this->roles()->where('slug', $slug)->exists();
    }

    public function hasAnyRole(array $slugs): bool
    {
        return $this->roles()->whereIn('slug', $slugs)->exists();
    }

    // ─── Accessors ────────────────────────────────────────────────────────────

    public function getAvatarUrlAttribute(): string
    {
        if ($this->logo) {
            return asset('storage/' . $this->logo);
        }
        return 'https://ui-avatars.com/api/?name=' . urlencode($this->name) . '&background=10b981&color=fff&size=128';
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'trial'        => '<span class="badge bg-info">Trial</span>',
            'active'       => '<span class="badge bg-success">Active</span>',
            'payment_due'  => '<span class="badge bg-warning text-dark">Payment Due</span>',
            'grace_period' => '<span class="badge bg-orange">Grace Period</span>',
            'suspended'    => '<span class="badge bg-danger">Suspended</span>',
            'expired'      => '<span class="badge bg-secondary">Expired</span>',
            'cancelled'    => '<span class="badge bg-dark">Cancelled</span>',
            default        => '<span class="badge bg-secondary">' . ucfirst($this->status) . '</span>',
        };
    }

    // ─── Scopes ───────────────────────────────────────────────────────────────

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeSuspended($query)
    {
        return $query->where('status', 'suspended');
    }

    public function scopeOnTrial($query)
    {
        return $query->where('status', 'trial');
    }

    public function scopeDueForBilling($query)
    {
        return $query->whereIn('status', ['active', 'trial'])
            ->where('next_billing_date', '<=', now());
    }
}
