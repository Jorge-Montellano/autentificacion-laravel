<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Categoria extends Model
{
    protected $table = 'categorias';
    protected $primaryKey = 'id';

    // solo se colocan los campos que quieres permitir que se asignen masivamente,
    protected $fillable = [
        'nombre',
        'descripcion'
    ];

    public function productos()
        {
            return $this->hasMany(Producto::class, 'categoria_id');
        }
}
