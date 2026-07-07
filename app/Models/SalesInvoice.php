<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SalesInvoice extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'company_id', 'customer_id', 'invoice_reference_no', 'fbr_invoice_number',
        'invoice_type', 'invoice_date', 'status', 'fbr_response',
        'buyer_ntn_cnic', 'buyer_business_name', 'buyer_address',
        'buyer_registration_type', 'buyer_province', 'buyer_strn',
        'total_excl_st', 'total_sales_tax', 'total_further_tax',
        'total_discount', 'total_amount', 'currency', 'submitted_at',
    ];

    protected function casts(): array
    {
        return [
            'invoice_date' => 'date',
            'submitted_at' => 'datetime',
            'total_excl_st' => 'decimal:2',
            'total_sales_tax' => 'decimal:2',
            'total_further_tax' => 'decimal:2',
            'total_discount' => 'decimal:2',
            'total_amount' => 'decimal:2',
        ];
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function lineItems()
    {
        return $this->hasMany(SalesInvoiceItem::class);
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'draft' => '<span class="badge bg-secondary">Draft</span>',
            'submitted' => '<span class="badge bg-primary">Submitted</span>',
            'successful' => '<span class="badge bg-success">Successful</span>',
            'failed' => '<span class="badge bg-danger">Failed</span>',
            default => '<span class="badge bg-secondary">' . ucfirst($this->status) . '</span>',
        };
    }

    public function isDraft(): bool
    {
        return $this->status === 'draft';
    }

    public function recalculateTotals(): void
    {
        $items = $this->lineItems;

        $this->update([
            'total_excl_st' => $items->sum('value_sales_excl_st'),
            'total_sales_tax' => $items->sum('sales_tax'),
            'total_further_tax' => $items->sum('further_tax'),
            'total_discount' => $items->sum('discount'),
            'total_amount' => $items->sum('total_sales_value'),
        ]);
    }

    public function scopeDraft($query)
    {
        return $query->where('status', 'draft');
    }

    public function scopeSubmitted($query)
    {
        return $query->whereIn('status', ['submitted', 'successful', 'failed']);
    }
}
