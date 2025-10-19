<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Movimiento extends Model
{
    use HasFactory;

    protected $fillable = [
        'tipo', 'cantidad', 'descripcion', 'repuesto_id', 'insumo_id'
    ];

    public function repuesto()
    {
        return $this->belongsTo(Repuesto::class);
    }

    public function insumo()
    {
        return $this->belongsTo(Insumo::class);
    }

}
