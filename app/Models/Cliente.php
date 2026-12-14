<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Cliente extends Model
{
    //
    protected $table = 'cliente';
    public $timestamps = false;


    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class);
    }    
}
