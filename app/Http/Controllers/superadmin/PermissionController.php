<?php

namespace App\Http\Controllers\superadmin;

use App\Http\Controllers\Controller;
use App\Models\Rol;
use App\Models\Permission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PermissionController extends Controller
{
    public function index()
    {
        $roles = Rol::all();
        $selectedRole = request('role_id', $roles->first()->idRol);
        
        // Definir módulos basados en tu estructura
        $modules = [
            'facturacion' => 'Facturación',
            'inventarios' => 'Inventarios',
            'notificaciones' => 'Notificaciones',
            'pedidos' => 'Pedidos',
            'productos' => 'Productos',
            'profile' => 'Perfil',
            'auth' => 'Autenticación',
            'clientes' => 'Clientes',
            'busqueda' => 'Búsqueda',
            'carrito' => 'Carrito'
        ];
        
        // Acciones básicas
        $actions = ['view', 'create', 'edit', 'delete'];
        
        // Obtener permisos actuales para el rol seleccionado
        $currentPermissions = [];
        $rolePermissions = DB::table('permission_role')
                            ->join('permissions', 'permission_role.permission_id', '=', 'permissions.id')
                            ->where('permission_role.role_id', $selectedRole)
                            ->select('permissions.*')
                            ->get();
        
        foreach ($rolePermissions as $permission) {
            $currentPermissions[$permission->module][$permission->action] = true;
        }
        
        return view('superadmin.permissions.index', compact(
            'roles',
            'selectedRole',
            'modules',
            'actions',
            'currentPermissions'
        ));
    }

    public function update(Request $request)
    {
        $request->validate([
            'role_id' => 'required|exists:roles,idRol',
            'permissions' => 'sometimes|array'
        ]);
        
        // Eliminar permisos existentes para este rol
        DB::table('permission_role')->where('role_id', $request->role_id)->delete();
        
        // Obtener todos los permisos disponibles
        $allPermissions = Permission::all();
        
        // Asignar nuevos permisos
        foreach ($request->permissions ?? [] as $module => $actions) {
            foreach ($actions as $action => $value) {
                if ($value) {
                    $permission = $allPermissions->firstWhere('module', $module)->firstWhere('action', $action);
                    if ($permission) {
                        DB::table('permission_role')->insert([
                            'role_id' => $request->role_id,
                            'permission_id' => $permission->id,
                            'created_at' => now(),
                            'updated_at' => now()
                        ]);
                    }
                }
            }
        }
        
        return back()->with('success', 'Permisos actualizados correctamente');
    }
}