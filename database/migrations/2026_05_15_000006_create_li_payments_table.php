<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('li_payments', function (Blueprint $table) {
            $table->id();
            $table->integer('payment');
            $table->string('detail');
            $table->foreignId('loan_id');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('li_payments');
    }
};
