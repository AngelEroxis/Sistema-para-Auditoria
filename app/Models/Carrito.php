<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Carrito extends Model
{
    use HasFactory;
    protected $fillable = ['id_cliente', 'id_producto','updated_at','created_at'];
    public function producto()
    {
        return $this->belongsTo(Producto::class, 'id_producto', 'id');
    }
    public function cliente()
    {
        return $this->belongsTo(User::class, 'id_cliente', 'id');
    }
}
