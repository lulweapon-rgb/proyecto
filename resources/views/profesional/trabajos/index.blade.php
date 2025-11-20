<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-bold text-2xl text-slate-800 leading-tight">
                    {{ __('Mis Trabajos') }}
                </h2>
                <p class="text-sm text-slate-500 mt-1">
                    Trabajos asignados y en progreso
                </p>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- Filtros -->
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-4 mb-6">
                <form method="GET" class="flex flex-wrap gap-4">
                    <select name="estado" class="border-slate-300 rounded-lg text-sm">
                        <option value="">Todos los estados</option>
                        <option value="asignada" {{ request('estado') == 'asignada' ? 'selected' : '' }}>Asignadas</option>
                        <option value="en_proceso" {{ request('estado') == 'en_proceso' ? 'selected' : '' }}>En Proceso</option>
                        <option value="finalizada" {{ request('estado') == 'finalizada' ? 'selected' : '' }}>Finalizadas</option>
                    </select>
                    <button type="submit" class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg">
                        Filtrar
                    </button>
                    @if(request('estado'))
                        <a href="{{ route('profesional.trabajos.index') }}" class="px-6 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold rounded-lg">
                            Limpiar
                        </a>
                    @endif
                </form>
            </div>

            <!-- Grid de Trabajos -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($trabajos as $trabajo)
                <div class="bg-white rounded-xl shadow-sm border border-slate-200 hover:shadow-lg transition-all overflow-hidden">
                    <div class="p-6">
                        <!-- Estado -->
                        <div class="mb-3">
                            @php
                                $estadoColors = [
                                    'asignada' => 'bg-purple-100 text-purple-700',
                                    'en_proceso' => 'bg-orange-100 text-orange-700',
                                    'finalizada' => 'bg-green-100 text-green-700',
                                ];
                                $colorClass = $estadoColors[$trabajo->estado] ?? 'bg-gray-100 text-gray-700';
                            @endphp
                            <span class="px-3 py-1 inline-flex text-xs font-semibold rounded-full {{ $colorClass }}">
                                {{ ucfirst(str_replace('_', ' ', $trabajo->estado)) }}
                            </span>
                        </div>

                        <!-- Título -->
                        <h3 class="text-lg font-bold text-slate-900 mb-2">
                            {{ $trabajo->titulo }}
                        </h3>

                        <!-- Categoría -->
                        <p class="text-sm text-slate-600 mb-4">
                            {{ $trabajo->categoriaServicio->nombre }}
                        </p>

                        <!-- Info -->
                        <div class="space-y-2 mb-4 text-sm">
                            <div class="flex items-center text-slate-600">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                                {{ $trabajo->cliente->nombre_completo }}
                            </div>
                            <div class="flex items-center text-slate-600">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                </svg>
                                {{ $trabajo->direccion }}
                            </div>
                            @if($trabajo->fecha_asignacion)
                            <div class="flex items-center text-slate-600">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                Asignado: {{ $trabajo->fecha_asignacion->format('d/m/Y') }}
                            </div>
                            @endif
                        </div>

                        <!-- Botón -->
                        <a href="{{ route('profesional.trabajos.show', $trabajo->id) }}" 
                           class="block w-full text-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg transition-all">
                            Ver Detalles
                        </a>
                    </div>
                </div>
                @empty
                <div class="col-span-full text-center py-12">
                    <svg class="w-16 h-16 text-slate-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                    <p class="text-slate-500 text-lg">No tienes trabajos asignados</p>
                </div>
                @endforelse
            </div>

            @if($trabajos->hasPages())
            <div class="mt-6">
                {{ $trabajos->links() }}
            </div>
            @endif

        </div>
    </div>
</x-app-layout>
