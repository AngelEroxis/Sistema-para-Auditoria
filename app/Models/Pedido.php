<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pedido extends Model
{
    use HasFactory;
    protected $fillable = [
        'id_cliente',
        'id_producto',
        'cantidad',
        'estado',
        'observaciones',
        'numero_pedido',
        'updated_at','created_at'
    ];

    public function ProductosUsuario(){
        return $this->belongsTo(Producto::class,'id_producto','id');
    }
    public function Clientes(){
        return $this->belongsTo(User::class,'id_cliente','id');
    }
}