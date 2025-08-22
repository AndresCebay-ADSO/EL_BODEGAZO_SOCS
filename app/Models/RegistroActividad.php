<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RegistroActividad extends Model
{
    protected $table = 'registro_actividades';
    
    protected $fillable = [
        'id',
        'accion',
        'modelo',
        'modelo_id',
        'detalles',
        'ip',
        'user_agent'
    ];

    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'id');
    }
}