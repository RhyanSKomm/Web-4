<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Atendimento_servico extends Model
{
    //
    protected $table = "atendimento_servico";
    public $timestamps = false;

    public function servico(): BelongsTo
    {
        return $this->belongsTo(Servico::class);
    }   


}
