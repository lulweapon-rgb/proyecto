<!-- Dashboard Profesional - Oficios Bolivia -->
<div class="space-y-8">
    
    <!-- Estado del Perfil -->
    <div>
        <div class="flex items-center mb-6">
            <div class="w-1 h-8 bg-gradient-to-b from-green-600 to-green-800 rounded-full mr-3"></div>
            <h4 class="text-xl font-bold text-slate-800">Mi Perfil Profesional</h4>
        </div>
        
        @php
            $profesional = auth()->user()->profesional;
        @endphp

        <div class="bg-gradient-to-r from-green-600 via-green-700 to-emerald-700 rounded-2xl shadow-xl overflow-hidden p-8">
            <div class="flex flex-col md:flex-row items-center justify-between gap-6">
                <div class="flex items-center space-x-6">
                    <div class="w-20 h-20 bg-white/20 backdrop-blur-sm rounded-2xl flex items-center justify-center">
                        <svg class="w-12 h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <div class="text-white">
                        <h3 class="text-2xl font-bold mb-2">{{ auth()->user()->nombre_completo }}</h3>
                        <div class="flex items-center space-x-4 text-sm">
                            <div class="flex items-center">
                                <svg class="w-4 h-4 mr-1 text-yellow-300" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                </svg>
                                <span class="font-semibold">{{ $profesional->calificacion_promedio ?? '0.0' }}</span>
                            </div>
                            <div class="flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <span>{{ $profesional->trabajos_completados ?? 0 }} trabajos completados</span>
                            </div>
                            <div>
                                @if($profesional && $profesional->verificado)
                                <span class="px-3 py-1 bg-white/20 backdrop-blur-sm rounded-full text-xs font-semibold flex items-center">
                                    <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                    </svg>
                                    Verificado
                                </span>
                                @else
                                <span class="px-3 py-1 bg-yellow-500/20 backdrop-blur-sm rounded-full text-xs font-semibold">
                                    Pendiente de verificación
                                </span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                <div class="flex items-center space-x-3">
                    <a href="{{ route('profesional.perfil.edit') }}" class="px-6 py-3 bg-white text-green-700 font-semibold rounded-lg hover:bg-green-50 transition-all flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                        Editar Perfil
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Publicaciones Disponibles -->
    <div>
        <div class="flex items-center mb-6">
            <div class="w-1 h-8 bg-gradient-to-b from-blue-600 to-blue-800 rounded-full mr-3"></div>
            <h4 class="text-xl font-bold text-slate-800">Publicaciones Disponibles</h4>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            
            <!-- Nuevas Publicaciones -->
            <div class="group bg-white border-2 border-blue-100 rounded-xl p-6 hover:border-blue-300 hover:shadow-xl transition-all duration-300">
                <div class="flex items-center justify-between mb-4">
                    <h5 class="font-bold text-lg text-blue-800">Nuevas</h5>
                    <div class="w-14 h-14 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/>
                        </svg>
                    </div>
                </div>
                
                <div class="mb-4">
                    <div class="flex items-baseline">
                        <span class="text-3xl font-bold text-blue-900">{{ \App\Models\Publicacion::where('estado', 'publicada')->count() }}</span>
                        <span class="ml-2 text-sm text-blue-600">disponibles</span>
                    </div>
                </div>
                
                <a href="{{ route('profesional.publicaciones.index') }}" 
                   class="flex items-center justify-center w-full bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white py-3 px-4 rounded-lg text-sm font-semibold shadow-md hover:shadow-lg transition-all">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>
                    Ver Publicaciones
                </a>
            </div>

            <!-- Mis Postulaciones -->
            <div class="group bg-white border-2 border-purple-100 rounded-xl p-6 hover:border-purple-300 hover:shadow-xl transition-all duration-300">
                <div class="flex items-center justify-between mb-4">
                    <h5 class="font-bold text-lg text-purple-800">Mis Postulaciones</h5>
                    <div class="w-14 h-14 bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                </div>
                
                <div class="mb-4">
                    <div class="flex items-baseline">
                        <span class="text-3xl font-bold text-purple-900">{{ \App\Models\Postulacion::where('profesional_id', auth()->id())->count() }}</span>
                        <span class="ml-2 text-sm text-purple-600">enviadas</span>
                    </div>
                </div>
                
                <a href="{{ route('profesional.postulaciones.index') }}" 
                   class="flex items-center justify-center w-full bg-gradient-to-r from-purple-600 to-purple-700 hover:from-purple-700 hover:to-purple-800 text-white py-3 px-4 rounded-lg text-sm font-semibold shadow-md hover:shadow-lg transition-all">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                    Ver Postulaciones
                </a>
            </div>

            <!-- Trabajos Activos -->
            <div class="group bg-white border-2 border-orange-100 rounded-xl p-6 hover:border-orange-300 hover:shadow-xl transition-all duration-300">
                <div class="flex items-center justify-between mb-4">
                    <h5 class="font-bold text-lg text-orange-800">En Progreso</h5>
                    <div class="w-14 h-14 bg-gradient-to-br from-orange-500 to-orange-600 rounded-xl flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                </div>
                
                <div class="mb-4">
                    <div class="flex items-baseline">
                        <span class="text-3xl font-bold text-orange-900">{{ \App\Models\Publicacion::where('profesional_asignado_id', auth()->id())->where('estado', 'en_proceso')->count() }}</span>
                        <span class="ml-2 text-sm text-orange-600">activos</span>
                    </div>
                </div>
                
                <a href="{{ route('profesional.trabajos.index') }}" 
                   class="flex items-center justify-center w-full bg-gradient-to-r from-orange-600 to-orange-700 hover:from-orange-700 hover:to-orange-800 text-white py-3 px-4 rounded-lg text-sm font-semibold shadow-md hover:shadow-lg transition-all">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                    Mis Trabajos
                </a>
            </div>

        </div>
    </div>

    <!-- Estadísticas Personales -->
    <div>
        <div class="flex items-center mb-6">
            <div class="w-1 h-8 bg-gradient-to-b from-indigo-600 to-indigo-800 rounded-full mr-3"></div>
            <h4 class="text-xl font-bold text-slate-800">Mis Estadísticas</h4>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            
            <!-- Trabajos Completados -->
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 hover:shadow-lg transition-all">
                <div class="flex items-center justify-between mb-3">
                    <div class="w-12 h-12 bg-gradient-to-br from-green-500 to-green-600 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                </div>
                <p class="text-sm font-medium text-slate-600 mb-1">Completados</p>
                <h4 class="text-3xl font-bold text-slate-900">{{ $profesional->trabajos_completados ?? 0 }}</h4>
                <p class="text-sm text-green-600 mt-2">Total histórico</p>
            </div>

            <!-- Calificación -->
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 hover:shadow-lg transition-all">
                <div class="flex items-center justify-between mb-3">
                    <div class="w-12 h-12 bg-gradient-to-br from-yellow-500 to-yellow-600 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                        </svg>
                    </div>
                </div>
                <p class="text-sm font-medium text-slate-600 mb-1">Calificación</p>
                <h4 class="text-3xl font-bold text-slate-900">{{ $profesional->calificacion_promedio ?? '0.0' }}</h4>
                <p class="text-sm text-yellow-600 mt-2">{{ $profesional->total_calificaciones ?? 0 }} reseñas</p>
            </div>

            <!-- Tasa de Aceptación -->
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 hover:shadow-lg transition-all">
                <div class="flex items-center justify-between mb-3">
                    <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-blue-600 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                        </svg>
                    </div>
                </div>
                <p class="text-sm font-medium text-slate-600 mb-1">Tasa Aceptación</p>
                @php
                    $postulaciones = \App\Models\Postulacion::where('profesional_id', auth()->id())->count();
                    $aceptadas = \App\Models\Postulacion::where('profesional_id', auth()->id())->where('estado', 'aceptada')->count();
                    $tasa = $postulaciones > 0 ? round(($aceptadas / $postulaciones) * 100) : 0;
                @endphp
                <h4 class="text-3xl font-bold text-slate-900">{{ $tasa }}%</h4>
                <p class="text-sm text-blue-600 mt-2">De postulaciones</p>
            </div>

            <!-- Disponibilidad -->
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 hover:shadow-lg transition-all">
                <div class="flex items-center justify-between mb-3">
                    <div class="w-12 h-12 bg-gradient-to-br from-purple-500 to-purple-600 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                </div>
                <p class="text-sm font-medium text-slate-600 mb-1">Estado</p>
                <h4 class="text-3xl font-bold text-slate-900">
                    @if($profesional && $profesional->disponible)
                    <span class="text-green-600">✓</span>
                    @else
                    <span class="text-red-600">✗</span>
                    @endif
                </h4>
                <p class="text-sm mt-2 {{ $profesional && $profesional->disponible ? 'text-green-600' : 'text-red-600' }}">
                    {{ $profesional && $profesional->disponible ? 'Disponible' : 'No disponible' }}
                </p>
            </div>

        </div>
    </div>

    <!-- Últimas Publicaciones -->
    <div>
        <div class="flex items-center mb-6">
            <div class="w-1 h-8 bg-gradient-to-b from-slate-600 to-slate-800 rounded-full mr-3"></div>
            <h4 class="text-xl font-bold text-slate-800">Últimas Publicaciones Disponibles</h4>
        </div>
        
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
            <div class="space-y-4">
                @forelse(\App\Models\Publicacion::where('estado', 'publicada')->latest()->take(5)->get() as $publicacion)
                <div class="flex items-center py-3 border-b border-slate-100 last:border-0 hover:bg-slate-50 rounded-lg px-3 transition-all">
                    <div class="flex-shrink-0 mr-4">
                        <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-blue-600 rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                        </div>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-semibold text-slate-900 truncate">
                            {{ $publicacion->titulo }}
                        </p>
                        <p class="text-xs text-slate-500 mt-1">
                            {{ $publicacion->categoriaServicio->nombre ?? 'Sin categoría' }} • {{ $publicacion->created_at->diffForHumans() }}
                        </p>
                    </div>
                    <div class="ml-4">
                        <a href="{{ route('profesional.publicaciones.show', $publicacion) }}" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg transition-all">
                            Ver Detalles
                        </a>
                    </div>
                </div>
                @empty
                <div class="text-center py-8">
                    <svg class="w-16 h-16 text-slate-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                    </svg>
                    <p class="text-slate-500">No hay publicaciones disponibles en este momento</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>

</div>
