@extends('layouts.app')

@section('title', 'Dashboard Superadmin')
@section('content')
<!-- Main Content -->
<main class="flex-1 p-6 container mx-auto max-w-7xl">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-3xl font-bold text-blue-600">Panel Superadministrador</h2>
        <div class="text-gray-500 select-none font-medium">
            {{ now()->translatedFormat('l, d F Y') }}
        </div>
    </div>

    <p class="mb-6 text-gray-600">Bienvenido, {{ auth()->user()->nomUsu }} {{ auth()->user()->apeUsu }}. Aquí puedes gestionar todos los aspectos del sistema.</p>

    <!-- Estadísticas Rápidas -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Usuarios Totales</p>
                    <p class="text-xl font-semibold text-gray-900">{{ $stats['total_usuarios'] }}</p>
                </div>
                <div class="bg-blue-100 p-3 rounded-full shadow-sm">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                </div>
            </div>
            <div class="mt-4">
                <a href="{{ route('superadmin.usuarios.index') }}" class="text-sm text-blue-600 font-semibold hover:underline">Ver todos</a>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Administradores</p>
                    <h3 class="text-2xl font-bold text-gray-900">{{ $stats['total_administradores'] }}</h3>
                </div>
                <div class="bg-blue-100 p-3 rounded-full shadow-sm">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                </div>
            </div>
            <div class="mt-4">
                <a href="{{ route('superadmin.administradores.index') }}" class="text-sm text-blue-600 font-semibold hover:underline">Gestionar</a>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Roles del Sistema</p>
                    <h3 class="text-2xl font-bold text-gray-900">{{ $stats['total_roles'] }}</h3>
                </div>
                <div class="bg-blue-100 p-3 rounded-full shadow-sm">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"/>
                    </svg>
                </div>
            </div>
            <div class="mt-4">
                <a href="{{ route('superadmin.roles.index') }}" class="text-sm text-blue-600 font-semibold hover:underline">Configurar</a>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Actividad Reciente</p>
                    <h3 class="text-2xl font-bold text-gray-900">{{ $stats['actividad_reciente'] }}</h3>
                </div>
                <div class="bg-blue-100 p-3 rounded-full shadow-sm">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                </div>
            </div>
            <div class="mt-4">
                <a href="#" class="text-sm text-blue-600 font-semibold hover:underline">Ver registro</a>
            </div>
        </div>
    </div>

    <!-- Gráfico de Actividad -->
    <div class="bg-white rounded-lg shadow-sm p-6 mb-8" style="min-height:180px;">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-xl font-semibold text-gray-800">Actividad del Sistema (Últimos 7 días)</h3>
            <div class="flex space-x-2">
                <button class="px-3 py-1 bg-blue-100 text-blue-600 rounded-md text-sm cursor-pointer">Semanal</button>
                <button class="px-3 py-1 bg-gray-100 text-gray-600 rounded-md text-sm cursor-pointer">Mensual</button>
            </div>
        </div>
        <canvas id="activityChart" height="150"></canvas>
    </div>

    <!-- Accesos Rápidos -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <a href="{{ route('superadmin.usuarios.index') }}" 
           class="bg-white border border-gray-200 rounded-lg p-6 shadow-sm hover:shadow-md transition duration-300 flex flex-col items-center">
            <div class="bg-blue-100 p-4 rounded-full mb-4 shadow-sm">
                <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                </svg>
            </div>
            <h3 class="font-semibold text-lg text-gray-800 mb-3">Usuarios</h3>
            <p class="text-gray-500 text-sm text-center leading-relaxed">Gestión de todos los usuarios</p>
        </a>

        <a href="{{ route('superadmin.administradores.index') }}" 
           class="bg-white border border-gray-200 rounded-lg p-6 shadow-sm hover:shadow-md transition duration-300 flex flex-col items-center">
            <div class="bg-blue-100 p-4 rounded-full mb-4 shadow-sm">
                <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                </svg>
            </div>
            <h3 class="font-semibold text-lg text-gray-800 mb-3">Administradores</h3>
            <p class="text-gray-500 text-sm text-center leading-relaxed">Gestión de usuarios administradores</p>
        </a>

        <a href="{{ route('superadmin.roles.index') }}" 
           class="bg-white border border-gray-200 rounded-lg p-6 shadow-sm hover:shadow-md transition duration-300 flex flex-col items-center">
            <div class="bg-blue-100 p-4 rounded-full mb-4 shadow-sm">
                <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"/>
                </svg>
            </div>
            <h3 class="font-semibold text-lg text-gray-800 mb-3">Roles</h3>
            <p class="text-gray-500 text-sm text-center leading-relaxed">Configuración de roles y permisos</p>
        </a>

        <a href="{{ route('superadmin.productos.index') }}" 
           class="bg-white border border-gray-200 rounded-lg p-6 shadow-sm hover:shadow-md transition duration-300 flex flex-col items-center">
            <div class="bg-blue-100 p-4 rounded-full mb-4 shadow-sm">
                <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M16 7v6M8 7v6M12 10v4"/>
                </svg>
            </div>
            <h3 class="font-semibold text-lg text-gray-800 mb-3">Productos</h3>
            <p class="text-gray-500 text-sm text-center leading-relaxed">Gestión del catálogo de productos</p>
        </a>
    </div>
</main>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const rawData = @json($activityData);

    // Preparar etiquetas para los últimos 7 días
    const last7Days = Array.from({length: 7}, (_, i) => {
        const date = new Date();
        date.setDate(date.getDate() - (6 - i));
        return date.toLocaleDateString('es-ES', { day: 'numeric', month: 'short' });
    });

    // Mapear datos faltantes como 0
    const completeData = last7Days.map(date => {
        const item = rawData.find(d => d.date === date);
        return item ? item.count : 0;
    });

    const ctx = document.getElementById('activityChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: last7Days,
            datasets: [{
                label: 'Actividad',
                data: completeData,
                backgroundColor: 'rgba(59, 130, 246, 0.7)', // Azul 500 con transparencia
                borderColor: 'rgba(59, 130, 246, 1)', // Azul 600
                borderWidth: 1,
                borderRadius: 4,
                barPercentage: 0.6,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0,
                        stepSize: 1
                    },
                    min: 0
                },
                x: {
                    grid: {
                        display: false
                    }
                }
            },
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    callbacks: {
                        label: ctx => `${ctx.parsed.y} actividad${ctx.parsed.y !== 1 ? 'es' : ''}`
                    }
                }
            }
        }
    });
});
</script>
@endpush