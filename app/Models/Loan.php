<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Loan extends Model
{
    use HasFactory;

    public static $PENDING = 'A';   // PENDIENTE
    public static $MELTED  = 'C';   // FUNDIDO
    public static $DONE    = 'CO';  // CONCLUIDO

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'date_end' => 'date:d/m/Y',
            'created_at' => 'datetime:d/m/Y H:i',
        ];
    }

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function payments()
    {
        return $this
            ->hasMany(LPayment::class)
            ->orderBy('created_at', 'desc');
    }

    public function paymentsInterest()
    {
        return $this
            ->hasMany(LiPayment::class)
            ->orderBy('created_at', 'desc');
    }
}
