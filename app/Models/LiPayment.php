<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LiPayment extends Model
{
    use HasFactory;

    protected $table = 'li_payments';
    protected $guarded = [];
}
