<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FormaPagamento extends Model
{
    protected $table = 'forma_pagamento';
    public $timestamps = false;

    public function itens()
    {
        return $this->hasMany(FormaPagamentoItem::class, 'forma_pagamento_id');
    }
}
