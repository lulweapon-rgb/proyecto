<!-- Dashboard Soporte - Oficios Bolivia -->
<div class="space-y-8">
    
    <!-- Gestión de Tickets/Solicitudes -->
    <div>
        <div class="flex items-center mb-6">
            <div class="w-1 h-8 bg-gradient-to-b from-purple-600 to-purple-800 rounded-full mr-3"></div>
            <h4 class="text-xl font-bold text-slate-800">Panel de Soporte</h4>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            
            <!-- Solicitudes Pendientes -->
            <div class="group bg-white border-2 border-yellow-100 rounded-xl p-6 hover:border-yellow-300 hover:shadow-xl transition-all duration-300">
                <div class="flex items-center justify-between mb-4">
                    <h5 class="font-bold text-lg text-yellow-800">Pendientes</h5>
                    <div class="w-14 h-14 bg-gradient-to-br from-yellow-500 to-yellow-600 rounded-xl flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                </div>
                
                <div class="mb-4">
                    <div class="flex items-baseline">
                        <span class="text-3xl font-bold text-yellow-900">{{ \App\Models\Publicacion::where('estado', 'pendiente')->count() }}</span>
                        <span class="ml-2 text-sm text-yellow-600">requieren atención</span>
                    </div>
                </div>
                
                <a href="{{ route('soporte.solicitudes.index') }}?estado=pendiente" 
                   class="flex items-center justify-center w-full bg-gradient-to-r from-yellow-600 to-yellow-700 hover:from-yellow-700 hover:to-yellow-800 text-white py-3 px-4 rounded-lg text-sm font-semibold shadow-md hover:shadow-lg transition-all">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>
                    Ver Pendientes
                </a>
            </div>

            <!-- En Proceso -->
            <div class="group bg-white border-2 border-blue-100 rounded-xl p-6 hover:border-blue-300 hover:shadow-xl transition-all duration-300">
                <div class="flex items-center justify-between mb-4">
                    <h5 class="font-bold text-lg text-blue-800">En Proceso</h5>
                    <div class="w-14 h-14 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                        </svg>
                    </div>
                </div>
                
                <div class="mb-4">
                    <div class="flex items-baseline">
                        <span class="text-3xl font-bold text-blue-900">{{ \App\Models\Publicacion::where('estado', 'en_proceso')->count() }}</span>
                        <span class="ml-2 text-sm text-blue-600">activas</span>
                    </div>
                </div>
                
                <a href="{{ route('soporte.solicitudes.index') }}?estado=en_proceso" 
                   class="flex items-center justify-center w-full bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white py-3 px-4 rounded-lg text-sm font-semibold shadow-md hover:shadow-lg transition-all">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>
                    Ver En Proceso
                </a>
            </div>

            <!-- Resueltas Hoy -->
            <div class="group bg-white border-2 border-green-100 rounded-xl p-6 hover:border-green-300 hover:shadow-xl transition-all duration-300">
                <div class="flex items-center justify-between mb-4">
                    <h5 class="font-bold text-lg text-green-800">Resueltas Hoy</h5>
                    <div class="w-14 h-14 bg-gradient-to-br from-green-500 to-green-600 rounded-xl flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                </div>
                
                <div class="mb-4">
                    <div class="flex items-baseline">
                        <span class="text-3xl font-bold text-green-900">{{ \App\Models\Publicacion::whereDate('fecha_finalizacion', today())->count() }}</span>
                        <span class="ml-2 text-sm text-green-600">completadas</span>
                    </div>
                </div>
                
                <a href="{{ route('soporte.solicitudes.index') }}?estado=finalizada" 
                   class="flex items-center justify-center w-full bg-gradient-to-r from-green-600 to-green-700 hover:from-green-700 hover:to-green-800 text-white py-3 px-4 rounded-lg text-sm font-semibold shadow-md hover:shadow-lg transition-all">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>
                    Ver Resueltas
                </a>
            </div>

        </div>
    </div>

    <!-- Búsqueda Rápida por Código -->
    <div>
        <div class="flex items-center mb-6">
            <div class="w-1 h-8 bg-gradient-to-b from-indigo-600 to-indigo-800 rounded-full mr-3"></div>
            <h4 class="text-xl font-bold text-slate-800">Búsqueda Rápida</h4>
        </div>
        
        <div class="bg-white border-2 border-indigo-100 rounded-xl p-8 hover:border-indigo-300 hover:shadow-xl transition-all duration-300">
            <div class="max-w-2xl mx-auto">
                <form action="{{ route('soporte.solicitudes.index') }}" method="GET" class="space-y-4">
                    <div>
                        <label for="codigo_solicitud" class="block text-sm font-medium text-slate-700 mb-2">
                            Buscar por Código de Solicitud
                        </label>
                        <div class="flex gap-3">
                            <div class="flex-1 relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                    </svg>
                                </div>
                                <input 
                                    type="text" 
                                    name="codigo_solicitud" 
                                    id="codigo_solicitud" 
                                    placeholder="Ej: SOL-2025-0001"
                                    class="w-full pl-10 pr-4 py-3 border-2 border-slate-200 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all"
                                    value="{{ request('codigo_solicitud') }}"
                                >
                            </div>
                            <button 
                                type="submit" 
                                class="px-8 py-3 bg-gradient-to-r from-indigo-600 to-indigo-700 hover:from-indigo-700 hover:to-indigo-800 text-white font-semibold rounded-lg shadow-md hover:shadow-lg transition-all flex items-center"
                            >
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                </svg>
                                Buscar
                            </button>
                        </div>
                    </div>
                    <p class="text-sm text-slate-500">
                        💡 <strong>Consejo:</strong> Puedes buscar por código completo o parcial de la solicitud
                    </p>
                </form>
            </div>
        </div>
    </div>

    <!-- Acceso Rápido -->
    <div>
        <div class="flex items-center mb-6">
            <div class="w-1 h-8 bg-gradient-to-b from-emerald-600 to-emerald-800 rounded-full mr-3"></div>
            <h4 class="text-xl font-bold text-slate-800">Acceso Rápido</h4>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            
            <!-- Todas las Solicitudes -->
            <a href="{{ route('soporte.solicitudes.index') }}" class="bg-white border-2 border-purple-100 rounded-xl p-6 hover:border-purple-300 hover:shadow-xl transition-all group">
                <div class="flex items-center">
                    <div class="w-16 h-16 bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl flex items-center justify-center shadow-lg mr-4 group-hover:scale-110 transition-transform">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                        </svg>
                    </div>
                    <div class="flex-1">
                        <h5 class="font-bold text-lg text-slate-900 mb-1">Todas las Solicitudes</h5>
                        <p class="text-sm text-slate-600">Ver lista completa de tickets</p>
                        <div class="mt-2">
                            <span class="text-2xl font-bold text-purple-600">{{ \App\Models\Publicacion::count() }}</span>
                            <span class="text-sm text-slate-500 ml-2">totales</span>
                        </div>
                    </div>
                    <svg class="w-6 h-6 text-slate-400 group-hover:text-purple-600 group-hover:translate-x-1 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </div>
            </a>

            <!-- Solicitudes con Problemas -->
            <a href="{{ route('soporte.solicitudes.index') }}?estado=rechazada,cancelada" class="bg-white border-2 border-red-100 rounded-xl p-6 hover:border-red-300 hover:shadow-xl transition-all group">
                <div class="flex items-center">
                    <div class="w-16 h-16 bg-gradient-to-br from-red-500 to-red-600 rounded-xl flex items-center justify-center shadow-lg mr-4 group-hover:scale-110 transition-transform">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                    </div>
                    <div class="flex-1">
                        <h5 class="font-bold text-lg text-slate-900 mb-1">Con Problemas</h5>
                        <p class="text-sm text-slate-600">Rechazadas o canceladas</p>
                        <div class="mt-2">
                            <span class="text-2xl font-bold text-red-600">{{ \App\Models\Publicacion::whereIn('estado', ['rechazada', 'cancelada'])->count() }}</span>
                            <span class="text-sm text-slate-500 ml-2">requieren atención</span>
                        </div>
                    </div>
                    <svg class="w-6 h-6 text-slate-400 group-hover:text-red-600 group-hover:translate-x-1 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </div>
            </a>

        </div>
    </div>

    <!-- Estadísticas de Atención -->
    <div>
        <div class="flex items-center mb-6">
            <div class="w-1 h-8 bg-gradient-to-b from-slate-600 to-slate-800 rounded-full mr-3"></div>
            <h4 class="text-xl font-bold text-slate-800">Mis Estadísticas</h4>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            
            <!-- Tickets Atendidos -->
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 hover:shadow-lg transition-all">
                <div class="flex items-center justify-between mb-3">
                    <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-blue-600 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                </div>
                <p class="text-sm font-medium text-slate-600 mb-1">Atendidos Hoy</p>
                <h4 class="text-3xl font-bold text-slate-900">
                    {{ auth()->user()->personalAdministrativo->solicitudes_atendidas ?? 0 }}
                </h4>
                <p class="text-sm text-blue-600 mt-2">Por mi</p>
            </div>

            <!-- Tiempo Promedio -->
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 hover:shadow-lg transition-all">
                <div class="flex items-center justify-between mb-3">
                    <div class="w-12 h-12 bg-gradient-to-br from-purple-500 to-purple-600 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                </div>
                <p class="text-sm font-medium text-slate-600 mb-1">Tiempo Promedio</p>
                <h4 class="text-3xl font-bold text-slate-900">2.5h</h4>
                <p class="text-sm text-purple-600 mt-2">Por ticket</p>
            </div>

            <!-- Satisfacción -->
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 hover:shadow-lg transition-all">
                <div class="flex items-center justify-between mb-3">
                    <div class="w-12 h-12 bg-gradient-to-br from-yellow-500 to-yellow-600 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                        </svg>
                    </div>
                </div>
                <p class="text-sm font-medium text-slate-600 mb-1">Satisfacción</p>
                <h4 class="text-3xl font-bold text-slate-900">4.9</h4>
                <p class="text-sm text-yellow-600 mt-2">Rating</p>
            </div>

            <!-- Pendientes Asignados -->
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 hover:shadow-lg transition-all">
                <div class="flex items-center justify-between mb-3">
                    <div class="w-12 h-12 bg-gradient-to-br from-orange-500 to-orange-600 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                        </svg>
                    </div>
                </div>
                <p class="text-sm font-medium text-slate-600 mb-1">En Mi Cola</p>
                <h4 class="text-3xl font-bold text-slate-900">
                    {{ \App\Models\Publicacion::where('estado', 'pendiente')->count() }}
                </h4>
                <p class="text-sm text-orange-600 mt-2">Por atender</p>
            </div>

        </div>
    </div>

    <!-- Actividad Reciente -->
    <div>
        <div class="flex items-center mb-6">
            <div class="w-1 h-8 bg-gradient-to-b from-teal-600 to-teal-800 rounded-full mr-3"></div>
            <h4 class="text-xl font-bold text-slate-800">Actividad Reciente del Sistema</h4>
        </div>
        
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
            <div class="space-y-4">
                @forelse(\App\Models\Publicacion::latest()->take(5)->get() as $publicacion)
                <div class="flex items-center py-3 border-b border-slate-100 last:border-0">
                    <div class="flex-shrink-0 mr-4">
                        @php
                            $estadoColors = [
                                'pendiente' => 'bg-yellow-100 text-yellow-700',
                                'publicada' => 'bg-blue-100 text-blue-700',
                                'en_proceso' => 'bg-purple-100 text-purple-700',
                                'finalizada' => 'bg-green-100 text-green-700',
                                'cancelada' => 'bg-red-100 text-red-700',
                            ];
                            $colorClass = $estadoColors[$publicacion->estado] ?? 'bg-gray-100 text-gray-700';
                        @endphp
                        <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $colorClass }}">
                            {{ ucfirst($publicacion->estado) }}
                        </span>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-slate-900 truncate">
                            {{ $publicacion->codigo_solicitud }}
                        </p>
                        <p class="text-xs text-slate-500">
                            {{ $publicacion->titulo }}
                        </p>
                    </div>
                    <div class="text-right ml-4">
                        <p class="text-xs text-slate-500">
                            {{ $publicacion->created_at->diffForHumans() }}
                        </p>
                    </div>
                </div>
                @empty
                <div class="text-center py-8">
                    <svg class="w-16 h-16 text-slate-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                    </svg>
                    <p class="text-slate-500">No hay actividad reciente</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>

</div>
