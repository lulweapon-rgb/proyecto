<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-bold text-2xl text-slate-800 leading-tight">
                    {{ __('Publicaciones Disponibles') }}
                </h2>
                <p class="text-sm text-slate-500 mt-1">
                    Encuentra trabajos que se ajusten a tu perfil
                </p>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <!-- Filtros -->
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-4 mb-6">
                <form method="GET" action="{{ route('profesional.publicaciones.index') }}" class="flex flex-wrap gap-4">
                    <div class="flex-1 min-w-[200px]">
                        <select name="categoria" class="w-full border-slate-300 rounded-lg text-sm">
                            <option value="">Todas las categorías</option>
                            @foreach(\App\Models\CategoriaServicio::where('activo', true)->orderBy('nombre')->get() as $cat)
                                <option value="{{ $cat->id }}" {{ request('categoria') == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->nombre }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex-1 min-w-[200px]">
                        <select name="ciudad" class="w-full border-slate-300 rounded-lg text-sm">
                            <option value="">Todas las ciudades</option>
                            <option value="La Paz" {{ request('ciudad') == 'La Paz' ? 'selected' : '' }}>La Paz</option>
                            <option value="Cochabamba" {{ request('ciudad') == 'Cochabamba' ? 'selected' : '' }}>Cochabamba</option>
                            <option value="Santa Cruz" {{ request('ciudad') == 'Santa Cruz' ? 'selected' : '' }}>Santa Cruz</option>
                        </select>
                    </div>
                    <button type="submit" class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg">
                        Filtrar
                    </button>
                    @if(request()->hasAny(['categoria', 'ciudad']))
                        <a href="{{ route('profesional.publicaciones.index') }}" class="px-6 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold rounded-lg">
                            Limpiar
                        </a>
                    @endif
                </form>
            </div>

            <!-- Grid de Publicaciones -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($publicaciones as $publicacion)
                <div class="bg-white rounded-xl shadow-sm border border-slate-200 hover:shadow-lg transition-all overflow-hidden group">
                    <div class="p-6">
                        <!-- Categoría Badge -->
                        <div class="flex items-center justify-between mb-3">
                            <span class="px-3 py-1 bg-blue-100 text-blue-700 text-xs font-semibold rounded-full">
                                {{ $publicacion->categoriaServicio->nombre }}
                            </span>
                            @if($publicacion->presupuesto_estimado)
                            <span class="text-sm font-bold text-green-600">
                                Bs. {{ number_format($publicacion->presupuesto_estimado, 0) }}
                            </span>
                            @endif
                        </div>

                        <!-- Título -->
                        <h3 class="text-lg font-bold text-slate-900 mb-2 group-hover:text-blue-600 transition-colors">
                            {{ $publicacion->titulo }}
                        </h3>

                        <!-- Descripción -->
                        <p class="text-sm text-slate-600 mb-4 line-clamp-2">
                            {{ $publicacion->descripcion }}
                        </p>

                        <!-- Información -->
                        <div class="space-y-2 mb-4 text-sm">
                            <div class="flex items-center text-slate-600">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                                {{ $publicacion->direccion }}
                            </div>
                            <div class="flex items-center text-slate-600">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                {{ $publicacion->fecha_requerida->format('d/m/Y') }}
                            </div>
                            <div class="flex items-center text-slate-600">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0"/>
                                </svg>
                                {{ $publicacion->postulaciones_count }} postulaciones
                            </div>
                        </div>

                        <!-- Botón -->
                        <a href="{{ route('profesional.publicaciones.show', $publicacion->id) }}" 
                           class="block w-full text-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg transition-all">
                            Ver Detalles y Postular
                        </a>
                    </div>
                </div>
                @empty
                <div class="col-span-full text-center py-12">
                    <svg class="w-16 h-16 text-slate-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                    </svg>
                    <p class="text-slate-500 text-lg">No hay publicaciones disponibles en este momento</p>
                    <p class="text-slate-400 text-sm mt-2">Vuelve más tarde para ver nuevas oportunidades</p>
                </div>
                @endforelse
            </div>

            <!-- Paginación -->
            @if($publicaciones->hasPages())
            <div class="mt-6">
                {{ $publicaciones->links() }}
            </div>
            @endif

        </div>
    </div>
</x-app-layout>
