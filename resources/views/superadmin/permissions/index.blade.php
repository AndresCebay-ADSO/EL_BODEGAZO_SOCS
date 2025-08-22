@extends('layouts.app')

@section('title', 'Gestión de Permisos')

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Encabezado -->
    <div class="mb-8">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-6">
            <div class="flex items-center">
                <div class="bg-gradient-to-r from-blue-500 to-blue-600 p-3 rounded-xl mr-4 shadow-md">
                    <i class="fas fa-key text-white text-xl"></i>
                </div>
                <div>
                    <h1 class="text-2xl font-bold text-gray-800">Gestión de Permisos</h1>
                    <p class="text-gray-600 text-sm">Controla los permisos de acceso para cada rol del sistema</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Panel principal -->
    <div class="bg-white rounded-xl shadow-lg overflow-hidden border border-gray-200">
        @if(session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4" role="alert">
                <div class="flex items-center">
                    <div class="py-1">
                        <i class="fas fa-check-circle text-green-500 mr-4"></i>
                    </div>
                    <div>
                        <p class="font-bold">Éxito</p>
                        <p class="text-sm">{{ session('success') }}</p>
                    </div>
                </div>
            </div>
        @endif

        <form action="{{ route('superadmin.permissions.update') }}" method="POST">
            @csrf
            @method('PUT')
            
            <!-- Selector de Rol -->
            <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                <div class="flex flex-col md:flex-row items-start md:items-center gap-4">
                    <label for="role_id" class="text-sm font-medium text-gray-700 whitespace-nowrap">Seleccionar Rol:</label>
                    <select name="role_id" id="role_id" class="block w-full md:w-64 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 py-2 px-3 border bg-white text-sm" onchange="this.form.submit()">
                        @foreach($roles as $role)
                            <option value="{{ $role->idRol }}" {{ (isset($selectedRole) && $selectedRole == $role->idRol) ? 'selected' : '' }}>
                                {{ $role->tipRol }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Lista de Permisos -->
            @isset($modules)
            <div class="divide-y divide-gray-200">
                @foreach($modules as $module => $moduleName)
                <div class="px-6 py-4 hover:bg-gray-50 transition duration-150">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <div class="bg-blue-100 p-2 rounded-lg mr-3">
                                <i class="fas fa-folder text-blue-600"></i>
                            </div>
                            <h3 class="text-lg font-medium text-gray-800">{{ $moduleName }}</h3>
                        </div>
                    </div>

                    @isset($actions)
                    <div class="mt-4 pl-12 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                        @foreach($actions as $action)
                        <div class="flex items-center">
                            <input type="checkbox" 
                                   id="perm_{{ $module }}_{{ $action }}" 
                                   name="permissions[{{ $module }}][{{ $action }}]" 
                                   value="1"
                                   class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                                   {{ (isset($currentPermissions[$module][$action]) && $currentPermissions[$module][$action]) ? 'checked' : '' }}>
                            <label for="perm_{{ $module }}_{{ $action }}" class="ml-2 text-sm text-gray-700 capitalize">
                                {{ $action }} 
                                <span class="text-gray-400 text-xs">({{ $module }}.{{ $action }})</span>
                            </label>
                        </div>
                        @endforeach
                    </div>
                    @endisset
                </div>
                @endforeach
            </div>
            @else
            <div class="p-8 text-center text-gray-500">
                <i class="fas fa-exclamation-triangle fa-2x mb-4"></i>
                <p>No se encontraron módulos para gestionar permisos</p>
            </div>
            @endisset

            <!-- Botón de Guardar -->
            <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 text-right">
                <button type="submit" class="bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-medium py-2.5 px-6 rounded-lg transition-all duration-300 shadow-lg hover:shadow-xl inline-flex items-center">
                    <i class="fas fa-save mr-2"></i> Guardar Cambios
                </button>
            </div>
        </form>
    </div>
</div>
@endsection