<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Producto extends Model
{
    use HasFactory;
    protected $table = 'productos';
    protected $fillable=[
        'Cod_Producto',
        'Descripcion_Producto',
        'Imagen_Producto',
        'Precio_Producto',
        'Oferta_Producto',
        'Categoria_Producto'
    ];

    public function categoria()
    {
        return $this->belongsTo(Categoria::class,'Categoria_Producto','id');
    }
    public function carrito()
    {
        return $this->hasMany(Carrito::class,'id','id');
    }
    public function PedidosUsuario()
    {
        return $this->hasMany(Pedido::class,'id','id_producto');
    }
    public function getUrlImagen()
    {
        return Storage::url($this->Imagen_Producto);
    }
}
