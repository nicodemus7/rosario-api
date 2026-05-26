<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wo_payments', function (Blueprint $table) {
            $table->id();
            $table->int('payment');
            $table->foreignId('work_order_id');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wo_payments');
    }
};
