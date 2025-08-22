<aside class="fixed left-0 top-0 h-screen w-64 bg-white shadow-lg z-40 flex flex-col">
    <!-- Encabezado fijo con gradiente azul -->
    <div class="px-6 py-4 bg-gradient-to-r from-blue-600 to-blue-700 sticky top-0 z-10">
        <h1 class="text-2xl font-bold text-white">Panel SuperAdmin</h1>
    </div>
    
    <!-- Menú de navegación desplazable -->
    <nav class="flex-1 px-2 py-4 space-y-1 overflow-y-auto">
        <!-- Perfil -->
        <a href="{{ route('superadmin.profile.show') }}" 
           class="flex items-center gap-3 px-3 py-2 rounded-md transition text-sm font-medium 
                  {{ request()->routeIs('superadmin.profile.*') ? 'bg-blue-100 text-blue-700' : 'text-gray-700 hover:bg-gray-100' }}">
            <svg class="w-5 h-5 {{ request()->routeIs('superadmin.profile.*') ? 'text-blue-600' : 'text-gray-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
            </svg>
            Perfil
        </a>

        <!-- Dashboard -->
        <a href="{{ route('superadmin.dashboard') }}" 
           class="flex items-center gap-3 px-3 py-2 rounded-md transition text-sm font-medium 
                  {{ request()->routeIs('superadmin.dashboard') ? 'bg-blue-100 text-blue-700' : 'text-gray-700 hover:bg-gray-100' }}">
            <svg class="w-5 h-5 {{ request()->routeIs('superadmin.dashboard') ? 'text-blue-600' : 'text-gray-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l9-9 9 9M4 10v10a1 1 0 001 1h3m10-11v10a1 1 0 01-1 1h-3m-6 0h6" />
            </svg>
            Inicio
        </a>

        <!-- Gestión de Usuarios -->
        <a href="{{ route('superadmin.usuarios.index') }}" 
           class="flex items-center gap-3 px-3 py-2 rounded-md transition text-sm font-medium 
                  {{ request()->routeIs('superadmin.usuarios.*') ? 'bg-blue-100 text-blue-700' : 'text-gray-700 hover:bg-gray-100' }}">
            <svg class="w-5 h-5 {{ request()->routeIs('superadmin.usuarios.*') ? 'text-blue-600' : 'text-gray-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
            </svg>
            Gestión de Usuarios
        </a>

        <!-- Administradores -->
        <a href="{{ route('superadmin.administradores.index') }}" 
           class="flex items-center gap-3 px-3 py-2 rounded-md transition text-sm font-medium 
                  {{ request()->routeIs('superadmin.administradores.*') ? 'bg-blue-100 text-blue-700' : 'text-gray-700 hover:bg-gray-100' }}">
            <svg class="w-5 h-5 {{ request()->routeIs('superadmin.administradores.*') ? 'text-blue-600' : 'text-gray-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
            </svg>
            Administradores
        </a>

        <!-- Roles -->
        <a href="{{ route('superadmin.roles.index') }}" 
           class="flex items-center gap-3 px-3 py-2 rounded-md transition text-sm font-medium 
                  {{ request()->routeIs('superadmin.roles.*') ? 'bg-blue-100 text-blue-700' : 'text-gray-700 hover:bg-gray-100' }}">
            <svg class="w-5 h-5 {{ request()->routeIs('superadmin.roles.*') ? 'text-blue-600' : 'text-gray-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z" />
            </svg>
            Roles
        </a>

        <!-- Permisos -->
        <a href="{{ route('superadmin.permissions.index') }}" 
           class="flex items-center gap-3 px-3 py-2 rounded-md transition text-sm font-medium 
                  {{ request()->routeIs('superadmin.permissions.*') ? 'bg-blue-100 text-blue-700' : 'text-gray-700 hover:bg-gray-100' }}">
            <svg class="w-5 h-5 {{ request()->routeIs('superadmin.permissions.*') ? 'text-blue-600' : 'text-gray-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Permisos
        </a>

        <!-- Productos -->
        <a href="{{ route('superadmin.productos.index') }}" 
           class="flex items-center gap-3 px-3 py-2 rounded-md transition text-sm font-medium 
                  {{ request()->routeIs('superadmin.productos.*') ? 'bg-blue-100 text-blue-700' : 'text-gray-700 hover:bg-gray-100' }}">
            <svg class="w-5 h-5 {{ request()->routeIs('superadmin.productos.*') ? 'text-blue-600' : 'text-gray-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2z" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7v6M8 7v6M12 10v4" />
            </svg>
            Productos
        </a>

        <!-- Inventarios -->
        <a href="{{ route('superadmin.inventarios.index') }}" 
           class="flex items-center gap-3 px-3 py-2 rounded-md transition text-sm font-medium 
                  {{ request()->routeIs('superadmin.inventarios.*') ? 'bg-blue-100 text-blue-700' : 'text-gray-700 hover:bg-gray-100' }}">
            <svg class="w-5 h-5 {{ request()->routeIs('superadmin.inventarios.*') ? 'text-blue-600' : 'text-gray-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
            </svg>
            Inventarios
        </a>

        <!-- Pedidos -->
        <a href="{{ route('superadmin.pedidos.index') }}" 
           class="flex items-center gap-3 px-3 py-2 rounded-md transition text-sm font-medium 
                  {{ request()->routeIs('superadmin.pedidos.*') ? 'bg-blue-100 text-blue-700' : 'text-gray-700 hover:bg-gray-100' }}">
            <svg class="w-5 h-5 {{ request()->routeIs('superadmin.pedidos.*') ? 'text-blue-600' : 'text-gray-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
            </svg>
            Pedidos
        </a>

        <!-- Notificaciones -->
        <a href="{{ route('superadmin.notificaciones.index') }}"
            class="flex items-center gap-3 px-3 py-2 rounded-md transition text-sm font-medium 
                  {{ request()->routeIs('superadmin.notificaciones.*') ? 'bg-blue-100 text-blue-700' : 'text-gray-700 hover:bg-gray-100' }}">
            <svg class="w-5 h-5 {{ request()->routeIs('superadmin.notificaciones.*') ? 'text-blue-600' : 'text-gray-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
            </svg>
            Notificaciones
        </a>
    </nav>

    <!-- Cerrar sesión (fijo en la parte inferior) -->
    <div class="px-4 py-3 border-t border-gray-200 bg-white sticky bottom-0">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full text-left text-blue-600 font-semibold hover:text-blue-800 transition flex items-center gap-2 text-sm">
                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 11-6 0v-1m3-12V4a1 1 0 011-1h4a1 1 0 011 1v3" />
                </svg>
                Cerrar sesión
            </button>
        </form>
    </div>
</aside>

<!-- Mobile sidebar toggle - Color azul -->
<div class="md:hidden fixed bottom-4 right-4 z-30">
    <button id="sidebar-toggle" class="p-3 bg-blue-600 text-white rounded-full shadow-lg transition transform hover:scale-110">
        <svg id="menu-icon" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
        </svg>
        <svg id="close-icon" class="w-6 h-6 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
        </svg>
    </button>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const sidebar = document.querySelector('aside');
    const toggleButton = document.getElementById('sidebar-toggle');
    const menuIcon = document.getElementById('menu-icon');
    const closeIcon = document.getElementById('close-icon');
    
    if(toggleButton && sidebar) {
        toggleButton.addEventListener('click', function(e) {
            e.stopPropagation();
            sidebar.classList.toggle('translate-x-0');
            sidebar.classList.toggle('-translate-x-full');
            menuIcon.classList.toggle('hidden');
            closeIcon.classList.toggle('hidden');
        });
    }
    
    document.addEventListener('click', function(e) {
        if(window.innerWidth < 768 && sidebar && !sidebar.contains(e.target) && e.target !== toggleButton) {
            sidebar.classList.remove('translate-x-0');
            sidebar.classList.add('-translate-x-full');
            menuIcon.classList.remove('hidden');
            closeIcon.classList.add('hidden');
        }
    });
});
</script>