<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'total_price', 'status', 'shipping_method',
        'shipping_cost', 'shipping_payment_type', 'courier_code', 'resi_number',
        'payment_status', 'payment_url', 'external_id',
        'shipping_address', 'recipient_name', 'recipient_phone',
        'voucher_code', 'discount_amount', 'is_seen_by_admin', 'completed_at',
        'paid_at',
    ];

    protected $casts = [
        'total_price' => 'decimal:2',
        'shipping_cost' => 'decimal:2',
        'completed_at' => 'datetime',
        'paid_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function getFormattedTotalAttribute()
    {
        return 'Rp ' . number_format($this->total_price, 0, ',', '.');
    }

    public function getFormattedIdAttribute()
    {
        return '#' . str_pad($this->id, 4, '0', STR_PAD_LEFT);
    }

    public function getCourierNameAttribute()
    {
        $couriers = [
            'jne' => 'JNE',
            'jnt' => 'J&T Express',
            'sicepat' => 'SiCepat',
            'pos' => 'POS Indonesia',
            'anteraja' => 'AnterAja',
            'tiki' => 'TIKI',
            'ninja' => 'Ninja Xpress',
            'lion' => 'Lion Parcel',
        ];

        return $couriers[strtolower($this->courier_code)] ?? strtoupper($this->courier_code);
    }

    public function getStatusBadgeAttribute()

    {
        return match($this->status) {
            'pending' => '<span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800">Pending</span>',
            'processing' => '<span class="px-2 py-1 text-xs rounded-full bg-blue-100 text-blue-800">Diproses</span>',
            'shipped' => '<span class="px-2 py-1 text-xs rounded-full bg-purple-100 text-purple-800">Dikirim</span>',
            'completed' => '<span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Selesai</span>',
            'cancelled' => '<span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800">Dibatalkan</span>',
            default => '<span class="px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-800">' . $this->status . '</span>',
        };
    }
}
