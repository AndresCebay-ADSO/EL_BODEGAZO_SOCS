@extends('layouts.app')

@section('title', 'Editar Rol')

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Encabezado -->
    <div class="mb-8">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-6">
            <div class="flex items-center">
                <div class="bg-gradient-to-r from-blue-500 to-blue-600 p-3 rounded-xl mr-4 shadow-md">
                    <i class="fas fa-user-tag text-white text-xl"></i>
                </div>
                <div>
                    <h1 class="text-2xl font-bold text-gray-800">Editar Rol: {{ $role->tipRol }}</h1>
                    <p class="text-gray-600 text-sm">Modifica los detalles de este rol</p>
                </div>
            </div>
            <a href="{{ route('superadmin.roles.index') }}" 
               class="bg-gradient-to-r from-gray-600 to-gray-700 hover:from-gray-700 hover:to-gray-800 text-white font-medium py-2.5 px-5 rounded-lg transition-all duration-300 shadow-lg hover:shadow-xl flex items-center">
                <i class="fas fa-arrow-left mr-2"></i> Volver
            </a>
        </div>
    </div>

    <!-- Panel principal -->
    <div class="bg-white rounded-xl shadow-lg overflow-hidden border border-gray-200">
        <form action="{{ route('superadmin.roles.update', $role->idRol) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                <h3 class="text-lg font-medium text-gray-900">Información del Rol</h3>
            </div>

            <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Nombre del Rol -->
                <div class="md:col-span-1">
                    <label for="tipRol" class="block text-sm font-medium text-gray-700 mb-1">Nombre del Rol *</label>
                    <input type="text" name="tipRol" id="tipRol" 
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('tipRol') border-red-500 @enderror" 
                           value="{{ old('tipRol', $role->tipRol) }}" required autofocus>
                    @error('tipRol')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Nivel del Rol -->
                <div class="md:col-span-1">
                    <label for="nivRol" class="block text-sm font-medium text-gray-700 mb-1">Nivel *</label>
                    <input type="number" name="nivRol" id="nivRol" 
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('nivRol') border-red-500 @enderror" 
                           value="{{ old('nivRol', $role->nivRol) }}" required>
                    <p class="mt-1 text-xs text-gray-500">0 para mayor privilegio</p>
                    @error('nivRol')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Descripción -->
                <div class="md:col-span-2">
                    <label for="desRol" class="block text-sm font-medium text-gray-700 mb-1">Descripción</label>
                    <textarea name="desRol" id="desRol" rows="3" 
                              class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('desRol') border-red-500 @enderror">{{ old('desRol', $role->desRol) }}</textarea>
                    @error('desRol')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Estado -->
                <div class="md:col-span-1">
                    <label for="estRol" class="block text-sm font-medium text-gray-700 mb-1">Estado *</label>
                    <select name="estRol" id="estRol" 
                            class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('estRol') border-red-500 @enderror" 
                            required>
                        <option value="Activo" {{ old('estRol', $role->estRol) == 'Activo' ? 'selected' : '' }}>Activo</option>
                        <option value="Inactivo" {{ old('estRol', $role->estRol) == 'Inactivo' ? 'selected' : '' }}>Inactivo</option>
                    </select>
                    @error('estRol')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Pie del formulario -->
            <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 flex justify-end space-x-4">
                <button type="submit" 
                        class="bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-medium py-2.5 px-6 rounded-lg transition-all duration-300 shadow-lg hover:shadow-xl flex items-center">
                    <i class="fas fa-save mr-2"></i> Guardar Cambios
                </button>
                <a href="{{ route('superadmin.roles.index') }}" 
                   class="bg-gradient-to-r from-gray-500 to-gray-600 hover:from-gray-600 hover:to-gray-700 text-white font-medium py-2.5 px-6 rounded-lg transition-all duration-300 shadow-lg hover:shadow-xl flex items-center">
                    <i class="fas fa-times mr-2"></i> Cancelar
                </a>
            </div>
        </form>
    </div>
</div>
@endsection