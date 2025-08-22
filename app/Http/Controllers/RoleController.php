<?php

namespace App\Http\Controllers;

use App\Models\Rol;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    public function index()
    {
        $roles = Rol::all();
        return view('superadmin.roles.index', compact('roles'));
    }

    public function create()
    {
        return view('superadmin.roles.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tipRol' => 'required|string|max:255',
            'nivRol' => 'required|integer',
            'desRol' => 'nullable|string',
            'estRol' => 'required|in:Activo,Inactivo'
        ]);

        Rol::create($validated);

        return redirect()->route('superadmin.roles.index')
            ->with('success', 'Rol creado exitosamente');
    }

    public function show(Rol $role)
    {
        return view('superadmin.roles.show', compact('role'));
    }

    public function edit(Rol $role)
    {
        return view('superadmin.roles.edit', compact('role'));
    }

    public function update(Request $request, Rol $role)
    {
        $validated = $request->validate([
            'tipRol' => 'required|string|max:255',
            'nivRol' => 'required|integer',
            'desRol' => 'nullable|string',
            'estRol' => 'required|in:Activo,Inactivo'
        ]);

        $role->update($validated);

        return redirect()->route('superadmin.roles.index')
            ->with('success', 'Rol actualizado exitosamente');
    }

    public function destroy(Rol $role)
    {
        $role->delete();
        return redirect()->route('superadmin.roles.index')
            ->with('success', 'Rol eliminado exitosamente');
    }

    public function restore($id)
    {
        Rol::withTrashed()->findOrFail($id)->restore();
        return redirect()->route('superadmin.roles.index')
            ->with('success', 'Rol restaurado exitosamente');
    }
}