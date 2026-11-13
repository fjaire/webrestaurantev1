<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    use HasFactory;

    protected $table = 'productos';

    protected $fillable = ['nombre', 'descripcion', 'precio', 'descuento', 'iva', 'ruta_imagen', 'fecha_creacion', 'fk_usuario_id'];

    // La tabla no tiene columnas created_at / updated_at
    public $timestamps = false;

    protected $casts = [
        'precio' => 'float',
        'descuento' => 'integer',
        'iva' => 'integer',
        'fecha_creacion' => 'datetime',
    ];
}
