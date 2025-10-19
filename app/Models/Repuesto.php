<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Repuesto extends Model
{
    use HasFactory;
}

public function categoria()
{
    return $this->belongsTo(Categoria::class);
}

public function movimientos()
{
    return $this->hasMany(Movimiento::class);
}
