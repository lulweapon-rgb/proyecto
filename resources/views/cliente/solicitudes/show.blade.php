<x-app-layout>
<x-slot name="header">
<div class="flex items-center justify-between">
<div>
<h2 class="font-bold text-2xl text-slate-800 leading-tight">
Solicitud {{ $solicitud->codigo_solicitud }}
</h2>
<p class="text-sm text-slate-500 mt-1">
Creada el {{ $solicitud->created_at->format('d/m/Y') }}
</p>
</div>
<div class="flex items-center space-x-3">
@if(in_array($solicitud->estado, ['publicada', 'postulaciones']))
<a href="{{ route('cliente.solicitudes.edit', $solicitud->id) }}" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg transition-all">
Editar
</a>
@endif
<a href="{{ route('cliente.solicitudes.index') }}" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold rounded-lg transition-all">
Volver
</a>
</div>
</div>
</x-slot>
<div class="py-6">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">
        
        <!-- Mensaje de éxito -->
        @if(session('success'))
        <div class="bg-green-50 border-2 border-green-200 rounded-xl p-4">
            <div class="flex items-center">
                <svg class="w-6 h-6 text-green-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <p class="text-green-800 font-semibold">{{ session('success') }}</p>
            </div>
        </div>
        @endif

        @if($errors->any())
        <div class="bg-red-50 border-2 border-red-200 rounded-xl p-4">
            <p class="text-red-800 font-semibold">{{ $errors->first() }}</p>
        </div>
        @endif

        <!-- Estado -->
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-slate-600 mb-2">Estado de la Solicitud</p>
                    @php
                        $estadoColors = [
                            'publicada' => 'bg-blue-100 text-blue-700 border-blue-200',
                            'postulaciones' => 'bg-indigo-100 text-indigo-700 border-indigo-200',
                            'asignada' => 'bg-purple-100 text-purple-700 border-purple-200',
                            'en_proceso' => 'bg-orange-100 text-orange-700 border-orange-200',
                            'finalizada' => 'bg-green-100 text-green-700 border-green-200',
                            'cancelada' => 'bg-red-100 text-red-700 border-red-200',
                        ];
                        $colorClass = $estadoColors[$solicitud->estado] ?? 'bg-gray-100 text-gray-700';
                    @endphp
                    <span class="px-4 py-2 inline-flex text-lg font-bold rounded-full border-2 {{ $colorClass }}">
                        {{ ucfirst(str_replace('_', ' ', $solicitud->estado)) }}
                    </span>
                </div>
                <div class="text-right">
                    @if(in_array($solicitud->estado, ['publicada', 'postulaciones']))
                    <p class="text-sm text-slate-600">Postulaciones recibidas</p>
                    <p class="text-3xl font-bold text-indigo-600">{{ $solicitud->postulaciones->count() }}</p>
                    @endif
                </div>
            </div>
        </div>

        <!-- Detalles del Servicio -->
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
            <h3 class="text-lg font-bold text-slate-800 mb-4">Detalles del Servicio</h3>
            
            <div class="space-y-4">
                <div>
                    <label class="text-sm font-medium text-slate-600">Categoría</label>
                    <p class="text-base text-slate-900 mt-1">{{ $solicitud->categoriaServicio->nombre }}</p>
                </div>

                <div>
                    <label class="text-sm font-medium text-slate-600">Título</label>
                    <p class="text-base text-slate-900 mt-1">{{ $solicitud->titulo }}</p>
                </div>

                <div>
                    <label class="text-sm font-medium text-slate-600">Descripción</label>
                    <p class="text-base text-slate-900 mt-1">{{ $solicitud->descripcion }}</p>
                </div>

                <div>
                    <label class="text-sm font-medium text-slate-600">Dirección</label>
                    <p class="text-base text-slate-900 mt-1">{{ $solicitud->direccion }}</p>
                    @if($solicitud->referencia)
                    <p class="text-sm text-slate-600 mt-1">Referencia: {{ $solicitud->referencia }}</p>
                    @endif
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="text-sm font-medium text-slate-600">Fecha Requerida</label>
                        <p class="text-base text-slate-900 mt-1">{{ $solicitud->fecha_requerida->format('d/m/Y') }}</p>
                    </div>

                    @if($solicitud->presupuesto_estimado)
                    <div>
                        <label class="text-sm font-medium text-slate-600">Presupuesto Estimado</label>
                        <p class="text-base text-slate-900 mt-1">Bs. {{ number_format($solicitud->presupuesto_estimado, 2) }}</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Profesional Asignado -->
        @if($solicitud->profesionalAsignado)
        <div class="bg-white rounded-xl shadow-sm border-2 border-green-200 p-6">
            <h3 class="text-lg font-bold text-slate-800 mb-4 flex items-center">
                <svg class="w-6 h-6 text-green-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                Profesional Asignado
            </h3>
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <div class="w-16 h-16 bg-gradient-to-br from-green-500 to-green-600 rounded-full flex items-center justify-center text-white font-bold text-xl mr-4">
                        {{ substr($solicitud->profesionalAsignado->nombre, 0, 1) }}
                    </div>
                    <div>
                        <p class="font-semibold text-slate-900 text-lg">{{ $solicitud->profesionalAsignado->nombre_completo }}</p>
                        <p class="text-sm text-slate-600">{{ $solicitud->profesionalAsignado->email }}</p>
                        <p class="text-sm text-slate-600">{{ $solicitud->profesionalAsignado->telefono }}</p>
                        @if($solicitud->profesionalAsignado->profesional)
                        <div class="flex items-center mt-2 text-sm">
                            <svg class="w-4 h-4 text-yellow-500 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.519-4.674z"/>
                            </svg>
                            <span class="font-semibold text-slate-700">{{ $solicitud->profesionalAsignado->profesional->calificacion_promedio }}</span>
                            <span class="text-slate-600 ml-2">({{ $solicitud->profesionalAsignado->profesional->trabajos_completados }} trabajos)</span>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        @endif

        <!-- Postulaciones -->
        @if($solicitud->postulaciones->count() > 0 && in_array($solicitud->estado, ['publicada', 'postulaciones']))
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
            <h3 class="text-lg font-bold text-slate-800 mb-4">
                Postulaciones Recibidas ({{ $solicitud->postulaciones->where('estado', 'pendiente')->count() }} pendientes)
            </h3>
            
            <div class="space-y-4">
                @foreach($solicitud->postulaciones->sortByDesc('created_at') as $postulacion)
                <div class="border-2 rounded-xl p-6 transition-all {{ $postulacion->estado === 'pendiente' ? 'border-indigo-200 bg-indigo-50' : 'border-slate-200 bg-slate-50' }}">
                    <div class="flex items-start justify-between mb-4">
                        <div class="flex items-center">
                            <div class="w-14 h-14 bg-gradient-to-br from-indigo-500 to-indigo-600 rounded-full flex items-center justify-center text-white font-bold text-lg mr-4">
                                {{ substr($postulacion->profesional->nombre, 0, 1) }}
                            </div>
                            <div>
                                <p class="font-bold text-slate-900 text-lg">{{ $postulacion->profesional->nombre_completo }}</p>
                                <div class="flex items-center mt-1">
                                    @if($postulacion->profesional->profesional)
                                    <svg class="w-4 h-4 text-yellow-500 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.519-4.674z"/>
                                    </svg>
                                    <span class="text-sm font-semibold text-slate-700">{{ $postulacion->profesional->profesional->calificacion_promedio }}</span>
                                    <span class="text-sm text-slate-600 ml-2">({{ $postulacion->profesional->profesional->trabajos_completados }} trabajos)</span>
                                    @if($postulacion->profesional->profesional->verificado)
                                    <svg class="w-5 h-5 text-blue-500 ml-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                    </svg>
                                    @endif
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div>
                            @if($postulacion->estado === 'pendiente')
                            <span class="px-3 py-1 bg-yellow-100 text-yellow-700 text-xs font-semibold rounded-full">Pendiente</span>
                            @elseif($postulacion->estado === 'aceptada')
                            <span class="px-3 py-1 bg-green-100 text-green-700 text-xs font-semibold rounded-full">Aceptada</span>
                            @else
                            <span class="px-3 py-1 bg-red-100 text-red-700 text-xs font-semibold rounded-full">Rechazada</span>
                            @endif
                        </div>
                    </div>

                    <!-- Propuesta -->
                    <div class="bg-white rounded-lg p-4 mb-4">
                        <p class="text-sm font-medium text-slate-600 mb-2">Mensaje:</p>
                        <p class="text-slate-900">{{ $postulacion->mensaje }}</p>
                    </div>

                    <!-- Detalles de la Oferta -->
                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div class="bg-white rounded-lg p-3">
                            <p class="text-xs text-slate-600 mb-1">Precio Propuesto</p>
                            <p class="text-2xl font-bold text-green-600">Bs. {{ number_format($postulacion->precio_propuesto, 2) }}</p>
                        </div>
                        <div class="bg-white rounded-lg p-3">
                            <p class="text-xs text-slate-600 mb-1">Tiempo Estimado</p>
                            <p class="text-2xl font-bold text-indigo-600">{{ $postulacion->dias_estimados }} días</p>
                        </div>
                    </div>

                    <p class="text-xs text-slate-500 mb-4">Postulado {{ $postulacion->created_at->diffForHumans() }}</p>

                    <!-- Botones de Acción -->
                    @if($postulacion->estado === 'pendiente')
                    <div class="flex space-x-3">
                        <form action="{{ route('cliente.solicitudes.postulaciones.aceptar', [$solicitud->id, $postulacion->id]) }}" 
                              method="POST" 
                              onsubmit="return confirm('¿Estás seguro de que deseas asignar este profesional? Las demás postulaciones serán rechazadas automáticamente.')"
                              class="flex-1">
                            @csrf
                            <button type="submit" 
                                    class="w-full px-6 py-3 bg-green-600 hover:bg-green-700 text-white font-bold rounded-lg transition-all flex items-center justify-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                                Aceptar y Asignar
                            </button>
                        </form>

                        <form action="{{ route('cliente.solicitudes.postulaciones.rechazar', [$solicitud->id, $postulacion->id]) }}" 
                              method="POST"
                              onsubmit="return confirm('¿Estás seguro de que deseas rechazar esta postulación?')">
                            @csrf
                            <button type="submit" 
                                    class="px-6 py-3 bg-red-600 hover:bg-red-700 text-white font-bold rounded-lg transition-all">
                                Rechazar
                            </button>
                        </form>
                    </div>
                    @endif
                </div>
                @endforeach
            </div>
        </div>
        @elseif(in_array($solicitud->estado, ['publicada', 'postulaciones']))
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-12 text-center">
            <svg class="w-16 h-16 text-slate-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
            </svg>
            <p class="text-slate-500 text-lg font-semibold mb-2">Aún no hay postulaciones</p>
            <p class="text-slate-400 text-sm">Los profesionales pueden ver tu solicitud y enviar sus propuestas</p>
        </div>
        @endif

    </div>
</div>
</x-app-layout> 