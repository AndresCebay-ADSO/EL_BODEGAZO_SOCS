<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use App\Models\Rol;

class SystemAdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(function ($request, $next) {
            $user = auth()->user();
            if (!$user->rol || $user->rol->nivRol !== Rol::SUPERADMIN) {
                abort(403, 'Acceso no autorizado');
            }
            return $next($request);
        });
    }

    public function index()
    {
        $adminRoleId = Rol::where('nivRol', Rol::ADMIN)->value('idRol');
        $superAdminRoleId = Rol::where('nivRol', Rol::SUPERADMIN)->value('idRol');

        $administradores = Usuario::whereIn('idRolUsu', [$adminRoleId, $superAdminRoleId])
                        ->with('rol')
                        ->orderBy('nomUsu')
                        ->paginate(10);

        return view('superadmin.administradores.index', compact('administradores'));
    }

    public function create()
    {
        $roles = Rol::whereIn('nivRol', [Rol::ADMIN, Rol::SUPERADMIN])->get();
        return view('superadmin.administradores.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nomUsu' => 'required|string|max:255',
            'apeUsu' => 'required|string|max:255',
            'emaUsu' => 'required|email|unique:usuarios,emaUsu',
            'telUsu' => 'nullable|string|max:10',
            'passUsu' => ['required', 'confirmed', Rules\Password::defaults()],
            'idRolUsu' => [
                'required',
                Rule::exists('roles', 'idRol')->where(function ($query) {
                    $query->whereIn('nivRol', [Rol::ADMIN, Rol::SUPERADMIN]);
                })
            ],
            'estadoUsu' => 'required|in:activo,inactivo'
        ]);

        Usuario::create([
            'nomUsu' => $request->nomUsu,
            'apeUsu' => $request->apeUsu,
            'emaUsu' => $request->emaUsu,
            'telUsu' => $request->telUsu,
            'passUsu' => Hash::make($request->passUsu),
            'idRolUsu' => $request->idRolUsu,
            'estadoUsu' => $request->estadoUsu,
        ]);

        return redirect()->route('administradores.index')
            ->with('success', 'Administrador creado exitosamente.');
    }

    public function edit(Usuario $admin)
    {
        $allowedRoles = Rol::whereIn('nivRol', [Rol::ADMIN, Rol::SUPERADMIN])
                         ->pluck('idRol')
                         ->toArray();

        if (!in_array($admin->idRolUsu, $allowedRoles)) {
            abort(403, 'El usuario no es un administrador');
        }

        $roles = Rol::whereIn('nivRol', [Rol::ADMIN, Rol::SUPERADMIN])->get();
        return view('superadmin.administradores.edit', compact('admin', 'roles'));
    }

    public function update(Request $request, Usuario $admin)
    {
        $allowedRoles = Rol::whereIn('nivRol', [Rol::ADMIN, Rol::SUPERADMIN])
                         ->pluck('idRol')
                         ->toArray();

        if (!in_array($admin->idRolUsu, $allowedRoles)) {
            abort(403, 'El usuario no es un administrador');
        }

        $rules = [
            'nomUsu' => 'required|string|max:255',
            'apeUsu' => 'required|string|max:255',
            'emaUsu' => 'required|email|unique:usuarios,emaUsu,'.$admin->id,
            'telUsu' => 'nullable|string|max:10',
            'idRolUsu' => [
                'required',
                Rule::exists('roles', 'idRol')->where(function ($query) {
                    $query->whereIn('nivRol', [Rol::ADMIN, Rol::SUPERADMIN]);
                })
            ],
            'estadoUsu' => 'required|in:activo,inactivo'
        ];

        if ($request->filled('passUsu')) {
            $rules['passUsu'] = ['confirmed', Rules\Password::defaults()];
        }

        $request->validate($rules);

        $data = $request->only(['nomUsu', 'apeUsu', 'emaUsu', 'telUsu', 'idRolUsu', 'estadoUsu']);

        if ($request->filled('passUsu')) {
            $data['passUsu'] = Hash::make($request->passUsu);
        }

        $admin->update($data);

        return redirect()->route('administradores.index')
            ->with('success', 'Administrador actualizado exitosamente.');
    }

    public function destroy(Usuario $admin)
    {
        $allowedRoles = Rol::whereIn('nivRol', [Rol::ADMIN, Rol::SUPERADMIN])
                         ->pluck('idRol')
                         ->toArray();

        if (!in_array($admin->idRolUsu, $allowedRoles)) {
            abort(403, 'El usuario no es un administrador');
        }

        if ($admin->id === auth()->id()) {
            return redirect()->back()
                ->with('error', 'No puedes eliminar tu propia cuenta');
        }

        $admin->delete();

        return redirect()->route('administradores.index')
            ->with('success', 'Administrador eliminado exitosamente.');
    }
}