<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Articulo extends Model
{
    use HasFactory;


    // Agrega los campos que pueden ser asignados masivamente
    protected $fillable = [
        'nombre',
        'slug',
        'color',
        'talla',
        'categoria',
        'imagen',
        'precio',
        'stock',
    ];
}
