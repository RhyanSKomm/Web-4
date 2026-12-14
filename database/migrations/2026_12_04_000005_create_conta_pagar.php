<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('conta_pagar', function (Blueprint $table) {
            $table->id();
            $table->string('documento');
            $table->foreignIdFor(App\Models\Fornecedor::class);
            $table->foreignIdFor(App\Models\Compra::class);
            $table->date('data_vencimento');
            $table->decimal('valor', 12, 2);
            $table->date('data_pagamento')->nullable();
            $table->string('situacao')->default('aberta');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('conta_pagar');
    }
};
