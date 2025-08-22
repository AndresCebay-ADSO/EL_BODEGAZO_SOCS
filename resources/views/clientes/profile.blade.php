@extends('layouts.app')

@section('title', 'Mi Perfil')

@section('content')
<div class="container mx-auto py-8">
    <div class="max-w-2xl mx-auto">
        <h1 class="text-3xl font-bold mb-6 text-primary-600">Mi Perfil</h1>
        
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                <i class="fas fa-check-circle mr-2"></i>
                {{ session('success') }}
            </div>
        @endif
        
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="mb-6">
                <h2 class="text-xl font-semibold mb-4">Información Personal</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nombre</label>
                        <p class="text-gray-900">{{ $usuario->nomUsu }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Apellido</label>
                        <p class="text-gray-900">{{ $usuario->apeUsu }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                        <p class="text-gray-900">{{ $usuario->emaUsu }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Teléfono</label>
                        <p class="text-gray-900">{{ $usuario->telUsu ?: 'No registrado' }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Dirección</label>
                        <p class="text-gray-900">{{ $usuario->dirUsu ?: 'No registrada' }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Tipo de Documento</label>
                        <p class="text-gray-900">{{ $usuario->TipdocUsu }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Número de Documento</label>
                        <p class="text-gray-900">{{ $usuario->numdocUsu ?: 'No registrado' }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Estado</label>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $usuario->estadoUsu == 'activo' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            <i class="fas {{ $usuario->estadoUsu == 'activo' ? 'fa-check-circle' : 'fa-times-circle' }} mr-1"></i>
                            {{ ucfirst($usuario->estadoUsu) }}
                        </span>
                    </div>
                </div>
            </div>
            
            <div class="flex justify-end">
                <a href="{{ route('clientes.profile.edit') }}" class="bg-primary-500 text-white px-4 py-2 rounded-md hover:bg-primary-600 transition">
                    <i class="fas fa-edit mr-2"></i>Editar Perfil
                </a>
            </div>
        </div>
    </div>
</div>
@endsection 