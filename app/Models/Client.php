<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    use HasFactory;

    public static $PENDING = 'A';   // PENDIENTE
    public static $MELTED  = 'C';   // FUNDIDO
    public static $DONE    = 'CO';  // CONCLUIDO

    protected $guarded = [];
}
