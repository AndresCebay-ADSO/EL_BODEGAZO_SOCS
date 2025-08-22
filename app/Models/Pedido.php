<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pedido extends Model
{
    protected $table = 'pedidos';
    protected $primaryKey = 'idPed';
    public $timestamps = false;

    protected $fillable = [
        'idUsuPed', 
        'idProPed', 
        'fecPed', 
        'prePed', 
        'estPed'
    ];

    protected $casts = [
        'fecPed' => 'datetime:Y-m-d H:i:s',
        'prePed' => 'decimal:2'
    ];

    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'idUsuPed', 'id');
    }

    public function producto()
    {
        return $this->belongsTo(Producto::class, 'idProPed', 'idPro');
    }
}