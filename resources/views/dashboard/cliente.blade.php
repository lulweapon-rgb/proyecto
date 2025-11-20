<!-- Dashboard Cliente - Oficios Bolivia -->
<div class="space-y-8">
    
    <!-- Acciones Rápidas -->
    <div>
        <div class="flex items-center mb-6">
            <div class="w-1 h-8 bg-gradient-to-b from-blue-600 to-blue-800 rounded-full mr-3"></div>
            <h4 class="text-xl font-bold text-slate-800">¿Qué necesitas hoy?</h4>
        </div>
        
        <div class="bg-gradient-to-r from-blue-600 via-indigo-700 to-purple-700 rounded-2xl shadow-xl overflow-hidden p-8">
            <div class="flex flex-col md:flex-row items-center justify-between gap-6">
                <div class="flex-1">
                    <h3 class="text-2xl font-bold text-white mb-2">Solicita un Servicio</h3>
                    <p class="text-blue-100 mb-6">
                        Encuentra profesionales calificados para cualquier trabajo que necesites
                    </p>
                    <a href="{{ route('cliente.solicitudes.create') }}" 
                       class="inline-flex items-center px-8 py-4 bg-white text-blue-700 font-bold rounded-xl shadow-lg hover:shadow-xl hover:scale-105 transition-all">
                        <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                        </svg>
                        Crear Nueva Solicitud
                    </a>
                </div>
                <div class="hidden lg:block">
                    <div class="w-32 h-32 bg-white/10 backdrop-blur-sm rounded-2xl flex items-center justify-center">
                        <svg class="w-20 h-20 text-white/80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Mis Solicitudes -->
    <div>
        <div class="flex items-center mb-6">
            <div class="w-1 h-8 bg-gradient-to-b from-indigo-600 to-indigo-800 rounded-full mr-3"></div>
            <h4 class="text-xl font-bold text-slate-800">Estado de Mis Solicitudes</h4>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            
            <!-- Pendientes -->
            <div class="bg-white rounded-xl shadow-sm border-2 border-yellow-200 p-6 hover:shadow-lg transition-all">
                <div class="flex items-center justify-between mb-3">
                    <div class="w-12 h-12 bg-gradient-to-br from-yellow-500 to-yellow-600 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                </div>
                <p class="text-sm font-medium text-slate-600 mb-1">Pendientes</p>
                <h4 class="text-3xl font-bold text-slate-900">
                    {{ \App\Models\Publicacion::where('cliente_id', auth()->id())->where('estado', 'pendiente')->count() }}
                </h4>
                <p class="text-sm text-yellow-600 mt-2">En revisión</p>
            </div>

            <!-- Publicadas -->
            <div class="bg-white rounded-xl shadow-sm border-2 border-blue-200 p-6 hover:shadow-lg transition-all">
                <div class="flex items-center justify-between mb-3">
                    <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-blue-600 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                        </svg>
                    </div>
                </div>
                <p class="text-sm font-medium text-slate-600 mb-1">Publicadas</p>
                <h4 class="text-3xl font-bold text-slate-900">
                    {{ \App\Models\Publicacion::where('cliente_id', auth()->id())->whereIn('estado', ['publicada', 'postulaciones'])->count() }}
                </h4>
                <p class="text-sm text-blue-600 mt-2">Recibiendo ofertas</p>
            </div>

            <!-- En Proceso -->
            <div class="bg-white rounded-xl shadow-sm border-2 border-purple-200 p-6 hover:shadow-lg transition-all">
                <div class="flex items-center justify-between mb-3">
                    <div class="w-12 h-12 bg-gradient-to-br from-purple-500 to-purple-600 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                        </svg>
                    </div>
                </div>
                <p class="text-sm font-medium text-slate-600 mb-1">En Proceso</p>
                <h4 class="text-3xl font-bold text-slate-900">
                    {{ \App\Models\Publicacion::where('cliente_id', auth()->id())->whereIn('estado', ['asignada', 'en_proceso'])->count() }}
                </h4>
                <p class="text-sm text-purple-600 mt-2">En ejecución</p>
            </div>

            <!-- Completadas -->
            <div class="bg-white rounded-xl shadow-sm border-2 border-green-200 p-6 hover:shadow-lg transition-all">
                <div class="flex items-center justify-between mb-3">
                    <div class="w-12 h-12 bg-gradient-to-br from-green-500 to-green-600 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                </div>
                <p class="text-sm font-medium text-slate-600 mb-1">Completadas</p>
                <h4 class="text-3xl font-bold text-slate-900">
                    {{ \App\Models\Publicacion::where('cliente_id', auth()->id())->where('estado', 'finalizada')->count() }}
                </h4>
                <p class="text-sm text-green-600 mt-2">Finalizadas</p>
            </div>

        </div>
    </div>

    <!-- Lista de Solicitudes Recientes -->
    <div>
        <div class="flex items-center justify-between mb-6">
            <div class="flex items-center">
                <div class="w-1 h-8 bg-gradient-to-b from-emerald-600 to-emerald-800 rounded-full mr-3"></div>
                <h4 class="text-xl font-bold text-slate-800">Mis Solicitudes Recientes</h4>
            </div>
            <a href="{{ route('cliente.solicitudes.index') }}" class="text-blue-600 hover:text-blue-700 font-semibold text-sm flex items-center">
                Ver todas
                <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
        </div>
        
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-slate-50 border-b border-slate-200">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Código</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Servicio</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Categoría</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Estado</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Fecha</th>
                            <th class="px-6 py-4 text-center text-xs font-semibold text-slate-600 uppercase tracking-wider">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse(\App\Models\Publicacion::where('cliente_id', auth()->id())->latest()->take(5)->get() as $solicitud)
                        <tr class="hover:bg-slate-50 transition-colors">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="text-sm font-mono font-semibold text-slate-900">{{ $solicitud->codigo_solicitud }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm font-medium text-slate-900">{{ $solicitud->titulo }}</div>
                                <div class="text-xs text-slate-500 truncate max-w-xs">{{ Str::limit($solicitud->descripcion, 50) }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="text-sm text-slate-600">{{ $solicitud->categoriaServicio->nombre ?? 'N/A' }}</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @php
                                    $estadoColors = [
                                        'pendiente' => 'bg-yellow-100 text-yellow-700 border-yellow-200',
                                        'publicada' => 'bg-blue-100 text-blue-700 border-blue-200',
                                        'postulaciones' => 'bg-indigo-100 text-indigo-700 border-indigo-200',
                                        'asignada' => 'bg-purple-100 text-purple-700 border-purple-200',
                                        'en_proceso' => 'bg-orange-100 text-orange-700 border-orange-200',
                                        'finalizada' => 'bg-green-100 text-green-700 border-green-200',
                                        'cancelada' => 'bg-red-100 text-red-700 border-red-200',
                                        'rechazada' => 'bg-gray-100 text-gray-700 border-gray-200',
                                    ];
                                    $colorClass = $estadoColors[$solicitud->estado] ?? 'bg-gray-100 text-gray-700 border-gray-200';
                                @endphp
                                <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full border {{ $colorClass }}">
                                    {{ ucfirst($solicitud->estado) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-500">
                                {{ $solicitud->created_at->format('d/m/Y') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                <a href="{{ route('cliente.solicitudes.show', $solicitud) }}" class="inline-flex items-center px-3 py-1 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold rounded-lg transition-all">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                    Ver
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center">
                                <svg class="w-16 h-16 text-slate-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                                </svg>
                                <p class="text-slate-500 mb-4">Aún no has creado ninguna solicitud</p>
                                <a href="{{ route('cliente.solicitudes.create') }}" class="inline-flex items-center px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg transition-all">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                                    </svg>
                                    Crear Mi Primera Solicitud
                                </a>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Categorías de Servicios -->
    <div>
        <div class="flex items-center mb-6">
            <div class="w-1 h-8 bg-gradient-to-b from-purple-600 to-purple-800 rounded-full mr-3"></div>
            <h4 class="text-xl font-bold text-slate-800">Servicios Disponibles</h4>
        </div>
        
        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-7 gap-4">
            @foreach(\App\Models\CategoriaServicio::where('activo', true)->orderBy('orden')->get() as $categoria)
            <a href="{{ route('cliente.solicitudes.create') }}?categoria={{ $categoria->id }}" class="group bg-white border-2 border-slate-200 rounded-xl p-4 hover:border-purple-300 hover:shadow-lg transition-all text-center">
                <div class="w-12 h-12 bg-gradient-to-br from-purple-500 to-purple-600 rounded-lg flex items-center justify-center mx-auto mb-3 group-hover:scale-110 transition-transform">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                </div>
                <p class="text-xs font-semibold text-slate-700 group-hover:text-purple-700">{{ $categoria->nombre }}</p>
            </a>
            @endforeach
        </div>
    </div>

</div>
