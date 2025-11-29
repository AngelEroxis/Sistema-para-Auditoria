<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cotizacion extends Model
{
    use HasFactory;
    protected $table="cotizaciones";
    protected $fillable=[
        'id_cliente',
        'cod_cotizacion',
        'descripcion',
        'cantidad',
        'precio_unitario',
        'subtotal',
        'estado',
        'updated_at','created_at'
    ];
    public function Cliente(){
        return $this->belongsTo(User::class, 'id_cliente','id');
    }
}
