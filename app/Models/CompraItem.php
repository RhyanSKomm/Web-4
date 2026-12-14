<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompraItem extends Model
{
    protected $table = 'compra_item';
    public $timestamps = false;

    public function compra()
    {
        return $this->belongsTo(Compra::class, 'compra_id');
    }

    public function produto()
    {
        return $this->belongsTo(Produto::class, 'produto_id');
    }
}
