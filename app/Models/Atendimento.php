<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Atendimento extends Model
{
    protected $table = 'atendimento';
    public $timestamps = false;


    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class);
    }   
    
    public function atendimento_servicos(): HasMany
    {
        return $this->hasMany(Atendimento_servico::class);
    }

    protected function casts(): array
{
    return [
        'data' => 'datetime:Y-m-d',
    ];
}
}


