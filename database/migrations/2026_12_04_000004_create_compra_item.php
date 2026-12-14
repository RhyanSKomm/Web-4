<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('compra_item', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(App\Models\Compra::class);
            $table->foreignIdFor(App\Models\Produto::class);
            $table->integer('quantidade');
            $table->decimal('valor_unitario', 12, 2);
            $table->decimal('valor_total', 12, 2);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('compra_item');
    }
};
