<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalesInvoiceItem extends Model
{
    protected $fillable = [
        'sales_invoice_id', 'item_id', 'sale_type', 'hs_code', 'product_description',
        'rate', 'uom', 'price_per_unit', 'quantity', 'value_sales_excl_st',
        'sales_tax', 'further_tax', 'fixed_retail_price', 'st_withheld_at_source',
        'extra_tax', 'fed_payable', 'discount', 'total_sales_value',
        'sro_schedule_no', 'sro_item_sr_no',
    ];

    protected function casts(): array
    {
        return [
            'rate' => 'decimal:2',
            'price_per_unit' => 'decimal:2',
            'quantity' => 'decimal:4',
            'value_sales_excl_st' => 'decimal:2',
            'sales_tax' => 'decimal:2',
            'further_tax' => 'decimal:2',
            'fixed_retail_price' => 'decimal:2',
            'st_withheld_at_source' => 'decimal:2',
            'extra_tax' => 'decimal:2',
            'fed_payable' => 'decimal:2',
            'discount' => 'decimal:2',
            'total_sales_value' => 'decimal:2',
        ];
    }

    public function salesInvoice()
    {
        return $this->belongsTo(SalesInvoice::class);
    }

    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    public static function calculateFromInput(array $data): array
    {
        $qty = (float) ($data['quantity'] ?? 1);
        $price = (float) ($data['price_per_unit'] ?? 0);
        $rate = (float) ($data['rate'] ?? 0);
        $discount = (float) ($data['discount'] ?? 0);
        $furtherTax = (float) ($data['further_tax'] ?? 0);

        $valueExcl = round($qty * $price, 2);
        $salesTax = round($valueExcl * ($rate / 100), 2);
        $total = round($valueExcl + $salesTax + $furtherTax - $discount, 2);

        return array_merge($data, [
            'value_sales_excl_st' => $valueExcl,
            'sales_tax' => $salesTax,
            'total_sales_value' => $total,
        ]);
    }
}
