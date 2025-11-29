<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Venta extends Model
{
    use HasFactory;
    protected $table="ventas";
    protected $fillable=[
        'id_user',
        'cod_venta',
        'nombres',
        'descripcion',
        'precio_unitario',
        'cantidad',
        'descuento',
        'subtotal',
        'forma_pago',
        'created_at',
        'updated_at',
    ];

    public function Empleado(){
        return $this->belongsTo(User::class, 'id_user','id');
    }
}
