<?php

use App\Models\Atendimento;
use App\Models\Servico;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('atendimento_servico', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Atendimento::class);
            $table->foreignIdFor(Servico::class);
            $table->decimal('valor', 8, 2);
            $table->string('observacao');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('atendimento_servico');
    }
};
