<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    // A: 'PENDIENTE',
    // E: 'ENTREGADO',
    // C: 'CANCELADO'
    public static $PENDING      = 'A';  // PENDIENTE
    public static $DELIVERED    = 'E';  // ENTREGADO
    public static $CANCELED     = 'C';  // CANCELADO

    protected $table = 'work_orders';
    protected $guarded = [];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function payments()
    {
        return $this
            ->hasMany(OrderPayment::class, 'work_order_id')
            ->orderBy('created_at', 'desc');
    }
}
