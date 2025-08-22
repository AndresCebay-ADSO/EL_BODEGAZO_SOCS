<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Usuario;
use App\Models\Rol;
use App\Models\RegistroActividad;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\Rule;

class SuperAdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(function ($request, $next) {
            if (!auth()->user()->rol || auth()->user()->rol->nivRol !== Rol::SUPERADMIN) {
                abort(403, 'Acceso no autorizado');
            }
            return $next($request);
        });
    }

    public function dashboard()
    {
        $adminRoleId = Rol::where('nivRol', Rol::ADMIN)->value('idRol');
        $superAdminRoleId = Rol::where('nivRol', Rol::SUPERADMIN)->value('idRol');

        $stats = [
            'total_usuarios' => Usuario::count(),
            'total_administradores' => Usuario::whereIn('idRolUsu', [$adminRoleId, $superAdminRoleId])->count(),
            'total_roles' => Rol::count(),
            'actividad_reciente' => RegistroActividad::where('created_at', '>=', now()->subDays(7))->count()
        ];

        $activityData = RegistroActividad::latest()->take(10)->get();

        return view('superadmin.dashboard', [
            'stats' => $stats,
            'activityData' => $activityData
        ]);
    }

    public function show()
    {
        return view('superadmin.profile.show', ['user' => Auth::user()]);
    }

    public function edit()
    {
        return view('superadmin.profile.edit', ['user' => Auth::user()]);
    }

    public function editPassword()
    {
        return view('superadmin.profile.password', [
            'user' => Auth::user()
        ]);
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required', function ($attribute, $value, $fail) {
                if (!Hash::check($value, Auth::user()->passUsu)) {
                    $fail('La contraseña actual no es correcta');
                }
            }],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = Auth::user();
        $user->passUsu = Hash::make($request->password);
        $user->save();

        return redirect()
               ->route('superadmin.profile.show')
               ->with('success', 'Contraseña actualizada correctamente');
    }

    public function update(Request $request)
    {
        $request->validate([
            'nomUsu' => 'required|string|max:255',
            'apeUsu' => 'required|string|max:255',
            'emaUsu' => ['required', 'email', Rule::unique('usuarios', 'emaUsu')->ignore(Auth::id())],
            'telUsu' => 'nullable|string|max:10',
            'dirUsu' => 'nullable|string|max:255',
        ]);

        $user = Auth::user();
        $user->update($request->only(['nomUsu', 'apeUsu', 'emaUsu', 'telUsu', 'dirUsu']));

        return redirect()->route('superadmin.profile.show')
                         ->with('success', 'Perfil actualizado correctamente.');
    }
}