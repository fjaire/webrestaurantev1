<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    use HasFactory;

    protected $table = 'productos';

    protected $fillable = ['nombre', 'descripcion', 'precio', 'descuento', 'iva', 'ruta_imagen', 'ingredientes', 'created_at', 'fk_usuario_id'];

    // La tabla no tiene columnas created_at / updated_at
    public $timestamps = false;

    protected $casts = [
        'precio' => 'float',
        'descuento' => 'integer',
        'iva' => 'integer',
        'created_at' => 'datetime',
    ];

    // Relación: un producto pertenece a una categoría
    public function categoria()
    {
        return $this->belongsTo(Categoria::class, 'fk_categoria_id');
    }
}
