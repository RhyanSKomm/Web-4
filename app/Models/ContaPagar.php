<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContaPagar extends Model
{
    protected $table = 'conta_pagar';
    public $timestamps = false;

    public function fornecedor()
    {
        return $this->belongsTo(Fornecedor::class, 'fornecedor_id');
    }

    public function compra()
    {
        return $this->belongsTo(Compra::class, 'compra_id');
    }

    protected function casts(): array
    {
        return [
            'data_vencimento' => 'datetime:Y-m-d',
            'data_pagamento' => 'datetime:Y-m-d',
        ];
    }
}
