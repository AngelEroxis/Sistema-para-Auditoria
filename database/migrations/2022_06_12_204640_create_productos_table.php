<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('productos', function (Blueprint $table) {
            $table->id();
            $table->string('Cod_Producto')->unique();
            $table->string('Descripcion_Producto');
            $table->string('Imagen_Producto');
            $table->decimal('Precio_Producto', 10, 2);
            $table->decimal('Oferta_Producto', 5, 2)->default(0);
            $table->unsignedBigInteger('Categoria_Producto');
            $table->foreign('Categoria_Producto')->references('id')->on('categorias');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('productos');
    }
};
