<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Permission extends Model
{
    protected $fillable = ['name', 'description', 'module', 'action'];
    
    public function roles()
    {
        return $this->belongsToMany(Rol::class, 'permission_role', 'permission_id', 'role_id')
                    ->withTimestamps();
    }
    
    // Método para crear permisos base
    public static function createBasePermissions()
    {
        $modules = [
            'facturacion' => 'Facturación',
            'inventarios' => 'Inventarios',
            // ... otros módulos
        ];
        
        $actions = [
            'view' => 'Ver',
            'create' => 'Crear',
            'edit' => 'Editar',
            'delete' => 'Eliminar'
        ];
        
        foreach ($modules as $module => $moduleName) {
            foreach ($actions as $action => $actionName) {
                self::firstOrCreate([
                    'name' => "$module.$action",
                    'description' => "$actionName $moduleName",
                    'module' => $module,
                    'action' => $action
                ]);
            }
        }
    }
}