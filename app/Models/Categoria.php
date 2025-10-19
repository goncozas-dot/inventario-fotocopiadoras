<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Categoria extends Model
{
    use HasFactory;

    protected $fillable = ['nombre'];

    public function repuestos()
    {
        return $this->hasMany(Repuesto::class);
    }

    public function insumos()
    {
        return $this->hasMany(Insumo::class);
    }

}
