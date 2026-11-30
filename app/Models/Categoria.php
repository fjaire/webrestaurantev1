<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Categoria extends Model
{
    use HasFactory;

    protected $table = 'categorias';

    protected $fillable = ['nombre', 'descripcion', 'fk_usuario_id'];

    //  Relación: una categoria pertenece a un usuario
    public function usuario()
    {
        return $this->belongsTo(User::class, 'fk_usuario_id');
    }

    //  Relación: una categoria tiene muchos productos
    public function productos()
    {
        return $this->hasMany(Producto::class, 'fk_categoria_id');
    }
}
