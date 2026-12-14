<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FormaPagamentoItem extends Model
{
    protected $table = 'forma_pagamento_item';
    public $timestamps = false;

    public function forma_pagamento()
    {
        return $this->belongsTo(FormaPagamento::class, 'forma_pagamento_id');
    }
}
