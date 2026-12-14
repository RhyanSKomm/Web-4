<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Venda extends Model
{
    protected $table = 'venda';
    public $timestamps = false;

    public function cliente()
    {
        return $this->belongsTo(Cliente::class, 'cliente_id');
    }

    public function forma_pagamento()
    {
        return $this->belongsTo(FormaPagamento::class, 'forma_pagamento_id');
    }

    public function itens()
    {
        return $this->hasMany(VendaItem::class, 'venda_id');
    }

    public function contas()
    {
        return $this->hasMany(ContaReceber::class, 'venda_id');
    }

    protected function casts(): array
    {
        return [
            'data' => 'datetime:Y-m-d',
        ];
    }
}
