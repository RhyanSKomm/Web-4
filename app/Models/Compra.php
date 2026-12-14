<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Compra extends Model
{
    protected $table = 'compra';
    public $timestamps = false;

    public function fornecedor()
    {
        return $this->belongsTo(Fornecedor::class, 'fornecedor_id');
    }

    public function forma_pagamento()
    {
        return $this->belongsTo(FormaPagamento::class, 'forma_pagamento_id');
    }

    public function itens()
    {
        return $this->hasMany(CompraItem::class, 'compra_id');
    }

    public function contas()
    {
        return $this->hasMany(ContaPagar::class, 'compra_id');
    }

    protected function casts(): array
    {
        return [
            'data' => 'datetime:Y-m-d',
        ];
    }
}
