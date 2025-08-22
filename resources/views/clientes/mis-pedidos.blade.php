@extends('layouts.app')

@section('title', 'Mis Pedidos')

@section('content')

@if (session('success'))
    <div class="bg-green-100 border border-green-400 text-green-800 px-4 py-3 rounded mb-6 text-center shadow-md">
        {{ session('success') }}
    </div>
@endif

{{-- Encabezado --}}
<div class="mb-6 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
    <div>
        <h2 class="text-3xl font-bold text-green-800">📋 Mis Pedidos</h2>
        @if($cliente)
            <p class="text-gray-600 mt-2">Cliente: <strong>{{ $cliente->nomUsu }} {{ $cliente->apeUsu }}</strong></p>
        @endif
    </div>
    <a href="{{ route('clientes.pedir.form') }}" style="background-color: #4A6741;" class="inline-block text-white px-6 py-2 rounded-full shadow hover:opacity-90 transition">
        ➕ Hacer Nuevo Pedido
    </a>
</div>

{{-- Filtros rápidos --}}
<div class="mb-6 flex flex-wrap gap-2">
    <a href="{{ route('clientes.mis-pedidos') }}" 
       class="px-4 py-2 rounded-full text-sm transition {{ !request('estado') ? 'text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }}" 
       @if(!request('estado')) style="background-color: #2F4156;" @endif>
        📋 Todos
    </a>
    <a href="{{ route('clientes.mis-pedidos', ['estado' => 'Por pagar']) }}" 
       class="px-4 py-2 rounded-full text-sm transition {{ request('estado') == 'Por pagar' ? 'text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }}" 
       @if(request('estado') == 'Por pagar') style="background-color: #2F4156;" @endif>
        💰 Por Pagar
    </a>
    <a href="{{ route('clientes.mis-pedidos', ['estado' => 'En camino']) }}" 
       class="px-4 py-2 rounded-full text-sm transition {{ request('estado') == 'En camino' ? 'text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }}" 
       @if(request('estado') == 'En camino') style="background-color: #2F4156;" @endif>
        🚚 En Camino
    </a>
    <a href="{{ route('clientes.mis-pedidos', ['estado' => 'Finalizado']) }}" 
       class="px-4 py-2 rounded-full text-sm transition {{ request('estado') == 'Finalizado' ? 'text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }}" 
       @if(request('estado') == 'Finalizado') style="background-color: #2F4156;" @endif>
        ✅ Finalizados
    </a>
</div>

@if ($pedidos->isEmpty())
    <div class="bg-yellow-50 border border-yellow-300 text-yellow-700 px-6 py-4 rounded-lg text-center shadow-md">
        @if(request('estado'))
            No tienes pedidos con estado "{{ request('estado') }}" aún.
        @else
            No tienes pedidos registrados aún.
        @endif
        <div class="mt-4">
            <a href="{{ route('clientes.pedir.form') }}" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 transition">
                Hacer mi primer pedido
            </a>
        </div>
    </div>
@else
    <div class="max-w-4xl mx-auto space-y-3">
        @foreach ($pedidos as $pedido)
            <div class="bg-white rounded-lg shadow-md p-4 hover:shadow-lg transition-shadow border border-gray-200">
                <div class="flex items-center justify-between">
                    {{-- Información del pedido --}}
                    <div class="flex items-center gap-4">
                        <div class="flex-shrink-0">
                            <h3 class="text-lg font-bold text-gray-800">Pedido #{{ $pedido->idPed }}</h3>
                            <p class="text-xs text-gray-500">{{ \Carbon\Carbon::parse($pedido->fecPed)->format('d/m/Y') }}</p>
                        </div>
                        
                        <div class="border-l border-gray-200 pl-4">
                            <p class="font-medium text-gray-800">{{ $pedido->producto->nomPro ?? 'Producto no disponible' }}</p>
                            @if($pedido->producto)
                                <p class="text-xs text-gray-500">
                                    {{ $pedido->producto->marPro ?? '-' }} • Talla {{ $pedido->producto->tallPro ?? '-' }}
                                </p>
                            @endif
                        </div>
                    </div>

                    {{-- Estado, precio y acción --}}
                    <div class="flex items-center gap-4">
                        <div class="text-right">
                            <p class="text-lg font-bold text-green-700">${{ number_format($pedido->prePed, 2) }}</p>
                            <span class="inline-block px-3 py-1 rounded-full text-xs font-medium
                                @if(strtolower($pedido->estPed) == 'por pagar') bg-yellow-100 text-yellow-700
                                @elseif(strtolower($pedido->estPed) == 'en camino') bg-blue-100 text-blue-700
                                @elseif(strtolower($pedido->estPed) == 'finalizado') bg-green-100 text-green-700
                                @else bg-gray-100 text-gray-600 @endif">
                                {{ ucfirst($pedido->estPed) }}
                            </span>
                        </div>
                        
                        <a href="{{ route('clientes.factura', $pedido->idPed) }}" 
                           style="background-color: #3B5998;" class="text-white py-2 px-4 rounded-lg hover:opacity-90 transition text-sm font-medium">
                            🧾 Factura
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>


@endif

@endsection
