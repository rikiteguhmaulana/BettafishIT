<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Voucher extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'title',
        'subtitle',
        'discount_label',
        'description',
        'min_purchase',
        'max_discount',
        'quantity',
        'limit_per_user',
        'used_count',
        'is_active',
    ];

    protected $casts = [
        'min_purchase' => 'decimal:2',
        'max_discount' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function getFormattedMinPurchaseAttribute()
    {
        return 'Rp ' . number_format($this->min_purchase, 0, ',', '.');
    }

    public function getFormattedMaxDiscountAttribute()
    {
        return $this->max_discount ? 'Rp ' . number_format($this->max_discount, 0, ',', '.') : '-';
    }
}
