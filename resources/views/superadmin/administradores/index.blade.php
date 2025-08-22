@extends('layouts.app')

@section('title', 'Administradores del Sistema')

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Encabezado -->
    <div class="mb-8">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-6">
            <div class="flex items-center">
                <div class="bg-gradient-to-r from-blue-500 to-blue-600 p-3 rounded-xl mr-4 shadow-md">
                    <i class="fas fa-user-shield text-white text-xl"></i>
                </div>
                <div>
                    <h1 class="text-2xl font-bold text-gray-800">Administradores del Sistema</h1>
                    <p class="text-gray-600 text-sm">Gestiona los administradores con acceso al sistema</p>
                </div>
            </div>
            <a href="{{ route('superadmin.administradores.create') }}" 
               class="bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-medium py-2.5 px-5 rounded-lg transition-all duration-300 shadow-lg hover:shadow-xl flex items-center">
                <i class="fas fa-plus mr-2"></i> Nuevo Administrador
            </a>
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

        <!-- Tabla -->
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            <div class="flex items-center">
                                <i class="fas fa-hashtag mr-2 text-gray-400"></i>
                                ID
                            </div>
                        </th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            <div class="flex items-center">
                                <i class="fas fa-user mr-2 text-gray-400"></i>
                                Nombre
                            </div>
                        </th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            <div class="flex items-center">
                                <i class="fas fa-envelope mr-2 text-gray-400"></i>
                                Email
                            </div>
                        </th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            <div class="flex items-center">
                                <i class="fas fa-user-tag mr-2 text-gray-400"></i>
                                Rol
                            </div>
                        </th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            <div class="flex items-center">
                                <i class="fas fa-clock mr-2 text-gray-400"></i>
                                Último acceso
                            </div>
                        </th>
                        <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Acciones</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($administradores as $admin)
                    <tr class="hover:bg-gray-50 transition duration-150 ease-in-out">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="text-gray-800 font-medium">#{{ $admin->id }}</span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 h-10 w-10 bg-blue-100 rounded-full flex items-center justify-center mr-3">
                                    <i class="fas fa-user text-blue-600"></i>
                                </div>
                                <div>
                                    <div class="text-sm font-medium text-gray-900">{{ $admin->nomUsu }} {{ $admin->apeUsu }}</div>
                                    <div class="text-xs text-gray-500">{{ $admin->estadoUsu == 'activo' ? 'Activo' : 'Inactivo' }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900">{{ $admin->emaUsu }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">
                                @switch($admin->idRolUsu)
                                    @case(1)
                                        Administrador
                                        @break
                                    @case(3)
                                        Super Administrador
                                        @break
                                    @default
                                        Sin rol definido
                                @endswitch
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900">
                                {{ $admin->last_login_at ? $admin->last_login_at->format('d/m/Y') : 'Nunca' }}
                            </div>
                            <div class="text-xs text-gray-500">
                                {{ $admin->last_login_at ? $admin->last_login_at->format('h:i A') : '' }}
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                            <div class="flex justify-end space-x-3">
                                <a href="{{ route('superadmin.administradores.edit', $admin) }}" 
                                   class="text-blue-600 hover:text-blue-900 hover:bg-blue-50 px-3 py-1.5 rounded-lg transition duration-200 flex items-center transform hover:scale-105"
                                   title="Editar">
                                    <i class="fas fa-edit mr-1"></i>
                                    <span class="hidden md:inline">Editar</span>
                                </a>
                                <form action="{{ route('superadmin.administradores.destroy', $admin) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="text-red-600 hover:text-red-900 hover:bg-red-50 px-3 py-1.5 rounded-lg transition duration-200 flex items-center transform hover:scale-105"
                                            onclick="return confirm('¿Estás seguro de eliminar este administrador?')"
                                            title="Eliminar">
                                        <i class="fas fa-trash-alt mr-1"></i>
                                        <span class="hidden md:inline">Eliminar</span>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-4 text-center">
                            <div class="p-12 text-center">
                                <div class="mx-auto h-24 w-24 text-gray-400">
                                    <i class="fas fa-user-slash text-4xl"></i>
                                </div>
                                <h3 class="mt-4 text-lg font-medium text-gray-900">No hay administradores registrados</h3>
                                <p class="mt-1 text-gray-500">Comienza agregando un nuevo administrador</p>
                                <div class="mt-6">
                                    <a href="{{ route('superadmin.administradores.create') }}" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-200">
                                        <i class="fas fa-plus mr-2"></i> Crear administrador
                                    </a>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- Paginación -->
        @if($administradores->hasPages())
        <div class="px-6 py-4 bg-gray-50 border-t border-gray-200">
            <div class="flex flex-col md:flex-row items-center justify-between">
                <div class="text-sm text-gray-500 mb-4 md:mb-0">
                    Mostrando <span class="font-medium">{{ $administradores->firstItem() }}</span> a <span class="font-medium">{{ $administradores->lastItem() }}</span> de <span class="font-medium">{{ $administradores->total() }}</span> registros
                </div>
                {{ $administradores->links() }}
            </div>
        </div>
        @endif
    </div>
</div>
@endsection