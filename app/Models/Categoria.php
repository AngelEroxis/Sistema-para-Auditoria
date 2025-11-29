<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Categoria extends Model
{
    use HasFactory;
    protected $table = 'categorias';
    protected $fillable=[
        'Nombre_Categoria'
    ];
    public function productos()
    {
        return $this->hasMany(Producto::class,'Categoria_Producto','id');
    }
}
