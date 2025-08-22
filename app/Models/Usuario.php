<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Usuario extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'usuarios';
    protected $primaryKey = 'id';

    protected $fillable = [
        'nomUsu',
        'apeUsu',
        'dirUsu',
        'telUsu',
        'TipdocUsu',
        'numdocUsu',
        'emaUsu',
        'passUsu',
        'idRolUsu',
        'estadoUsu',
    ];

    protected $hidden = [
        'passUsu',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    // Campo de autenticación personalizado
    public function getAuthIdentifierName()
    {
        return 'emaUsu';
    }

    // Campo de contraseña personalizado
    public function getAuthPassword()
    {
        return $this->passUsu;
    }

    // Relación con pedidos
    public function pedidos()
    {
        return $this->hasMany(Pedido::class, 'idUsuPed', 'id');
    }

    // Relación con notificaciones
    public function notificaciones()
    {
        return $this->hasMany(Notificacion::class, 'idUsuNot', 'id');
    }

    // Relación con rol (belongsTo)
    public function rol()
    {
        return $this->belongsTo(Rol::class, 'idRolUsu', 'idRol');
    }

    // Métodos de verificación de roles
    public function isAdmin()
    {
        return optional($this->rol)->tipRol === 'admin';
    }

    public function isCliente()
    {
        return optional($this->rol)->tipRol === 'cliente';
    }

    // Método para obtener el nombre completo
    public function getNombreCompletoAttribute()
    {
        return $this->nomUsu . ' ' . $this->apeUsu;
    }
}