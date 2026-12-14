<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('forma_pagamento_item', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(App\Models\FormaPagamento::class);
            $table->decimal('porcentagem', 5, 2);
            $table->integer('dia');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('forma_pagamento_item');
    }
};
