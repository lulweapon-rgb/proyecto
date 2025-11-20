<!-- Dashboard Gerente - Oficios Bolivia -->
<div class="space-y-8">
    
    <!-- Métricas Principales -->
    <div>
        <div class="flex items-center mb-6">
            <div class="w-1 h-8 bg-gradient-to-b from-yellow-600 to-yellow-800 rounded-full mr-3"></div>
            <h4 class="text-xl font-bold text-slate-800">Métricas Principales</h4>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            
            <!-- Publicaciones del Mes -->
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 hover:shadow-lg transition-all">
                <div class="flex items-center justify-between mb-3">
                    <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-blue-600 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                </div>
                <p class="text-sm font-medium text-slate-600 mb-1">Publicaciones Este Mes</p>
                <h4 class="text-3xl font-bold text-slate-900">
                    {{ \App\Models\Publicacion::whereMonth('created_at', now()->month)->count() }}
                </h4>
                <p class="text-sm text-blue-600 mt-2">En el mes actual</p>
            </div>

            <!-- Tasa de Conversión -->
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 hover:shadow-lg transition-all">
                <div class="flex items-center justify-between mb-3">
                    <div class="w-12 h-12 bg-gradient-to-br from-green-500 to-green-600 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                        </svg>
                    </div>
                </div>
                <p class="text-sm font-medium text-slate-600 mb-1">Tasa de Conversión</p>
                @php
                    $total = \App\Models\Publicacion::count();
                    $finalizadas = \App\Models\Publicacion::where('estado', 'finalizada')->count();
                    $tasa = $total > 0 ? round(($finalizadas / $total) * 100, 1) : 0;
                @endphp
                <h4 class="text-3xl font-bold text-slate-900">{{ $tasa }}%</h4>
                <p class="text-sm text-green-600 mt-2">Completadas</p>
            </div>

            <!-- Profesionales Activos -->
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 hover:shadow-lg transition-all">
                <div class="flex items-center justify-between mb-3">
                    <div class="w-12 h-12 bg-gradient-to-br from-purple-500 to-purple-600 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                    </div>
                </div>
                <p class="text-sm font-medium text-slate-600 mb-1">Profesionales Activos</p>
                <h4 class="text-3xl font-bold text-slate-900">
                    {{ \App\Models\Profesional::where('disponible', true)->count() }}
                </h4>
                <p class="text-sm text-purple-600 mt-2">Disponibles</p>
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
                <h4 class="text-3xl font-bold text-slate-900">4.8</h4>
                <p class="text-sm text-yellow-600 mt-2">Promedio general</p>
            </div>

        </div>
    </div>

    <!-- Reportes y Estadísticas -->
    <div>
        <div class="flex items-center mb-6">
            <div class="w-1 h-8 bg-gradient-to-b from-indigo-600 to-indigo-800 rounded-full mr-3"></div>
            <h4 class="text-xl font-bold text-slate-800">Reportes y Estadísticas</h4>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            
            <!-- Reportes Generales -->
            <a href="{{ route('gerente.reportes.index') }}" class="bg-white border-2 border-indigo-100 rounded-xl p-6 hover:border-indigo-300 hover:shadow-xl transition-all group">
                <div class="flex items-center">
                    <div class="w-16 h-16 bg-gradient-to-br from-indigo-500 to-indigo-600 rounded-xl flex items-center justify-center shadow-lg mr-4 group-hover:scale-110 transition-transform">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    <div class="flex-1">
                        <h5 class="font-bold text-lg text-slate-900 mb-1">Reportes Generales</h5>
                        <p class="text-sm text-slate-600">Ver informes detallados del sistema</p>
                    </div>
                    <svg class="w-6 h-6 text-slate-400 group-hover:text-indigo-600 group-hover:translate-x-1 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </div>
            </a>

            <!-- Estadísticas Avanzadas -->
            <a href="{{ route('gerente.estadisticas.index') }}" class="bg-white border-2 border-emerald-100 rounded-xl p-6 hover:border-emerald-300 hover:shadow-xl transition-all group">
                <div class="flex items-center">
                    <div class="w-16 h-16 bg-gradient-to-br from-emerald-500 to-emerald-600 rounded-xl flex items-center justify-center shadow-lg mr-4 group-hover:scale-110 transition-transform">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 8v8m-4-5v5m-4-2v2m-2 4h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <div class="flex-1">
                        <h5 class="font-bold text-lg text-slate-900 mb-1">Estadísticas Avanzadas</h5>
                        <p class="text-sm text-slate-600">Análisis detallado de métricas</p>
                    </div>
                    <svg class="w-6 h-6 text-slate-400 group-hover:text-emerald-600 group-hover:translate-x-1 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </div>
            </a>

        </div>
    </div>

    <!-- Resumen Operacional -->
    <div>
        <div class="flex items-center mb-6">
            <div class="w-1 h-8 bg-gradient-to-b from-slate-600 to-slate-800 rounded-full mr-3"></div>
            <h4 class="text-xl font-bold text-slate-800">Resumen Operacional</h4>
        </div>
        
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                
                <!-- Estado de Solicitudes -->
                <div>
                    <h5 class="font-semibold text-slate-700 mb-4 flex items-center">
                        <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center mr-2">
                            <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                            </svg>
                        </div>
                        Estado de Solicitudes
                    </h5>
                    <div class="space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-slate-600">Pendientes</span>
                            <span class="font-semibold text-yellow-600">{{ \App\Models\Publicacion::where('estado', 'pendiente')->count() }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-slate-600">En Proceso</span>
                            <span class="font-semibold text-blue-600">{{ \App\Models\Publicacion::where('estado', 'en_proceso')->count() }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-slate-600">Finalizadas</span>
                            <span class="font-semibold text-green-600">{{ \App\Models\Publicacion::where('estado', 'finalizada')->count() }}</span>
                        </div>
                    </div>
                </div>

                <!-- Categorías Populares -->
                <div>
                    <h5 class="font-semibold text-slate-700 mb-4 flex items-center">
                        <div class="w-8 h-8 bg-purple-100 rounded-lg flex items-center justify-center mr-2">
                            <svg class="w-4 h-4 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                            </svg>
                        </div>
                        Categorías Top
                    </h5>
                    <div class="space-y-3">
                        @foreach(\App\Models\CategoriaServicio::withCount('publicaciones')->orderBy('publicaciones_count', 'desc')->take(3)->get() as $categoria)
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-slate-600">{{ $categoria->nombre }}</span>
                            <span class="font-semibold text-purple-600">{{ $categoria->publicaciones_count }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- Actividad Reciente -->
                <div>
                    <h5 class="font-semibold text-slate-700 mb-4 flex items-center">
                        <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center mr-2">
                            <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                            </svg>
                        </div>
                        Actividad Hoy
                    </h5>
                    <div class="space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-slate-600">Nuevos Usuarios</span>
                            <span class="font-semibold text-blue-600">{{ \App\Models\User::whereDate('created_at', today())->count() }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-slate-600">Publicaciones</span>
                            <span class="font-semibold text-purple-600">{{ \App\Models\Publicacion::whereDate('created_at', today())->count() }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-slate-600">Finalizadas</span>
                            <span class="font-semibold text-green-600">{{ \App\Models\Publicacion::whereDate('fecha_finalizacion', today())->count() }}</span>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

</div>
