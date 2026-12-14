<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContaReceber extends Model
{
    protected $table = 'conta_receber';
    public $timestamps = false;

    public function cliente()
    {
        return $this->belongsTo(Cliente::class, 'cliente_id');
    }

    public function venda()
    {
        return $this->belongsTo(Venda::class, 'venda_id');
    }

    protected function casts(): array
    {
        return [
            'data_vencimento' => 'datetime:Y-m-d',
            'data_pagamento' => 'datetime:Y-m-d',
        ];
    }
}
