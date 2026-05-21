<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Compra extends Model
{
    protected $table = 'titulodecompras';
    protected $primaryKey = 'id_compra';
    public $timestamps = false;
    protected $guarded = [];

    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'id_usuario');
    }
    public function detalles()
    {
        return $this->hasMany(DetalleCompra::class, 'id_compra');
    }
}