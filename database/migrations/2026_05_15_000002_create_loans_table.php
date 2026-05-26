<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('loans', function (Blueprint $table) {
            $table->id();
            $table->string('code');
            $table->decimal('weight', 10, 2);
            $table->integer('jewelry_amount');
            $table->integer('interest');
            $table->string('detail');
            $table->date('date_end');
            $table->string('state');
            $table->foreignId('client_id');
            $table->foreignId('user_id');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('loans');
    }
};
