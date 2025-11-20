<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-bold text-2xl text-slate-800 leading-tight">
                    Solicitud {{ $solicitud->codigo_solicitud }}
                </h2>
                <p class="text-sm text-slate-500 mt-1">
                    Creada el {{ $solicitud->created_at->format('d/m/Y H:i') }}
                </p>
            </div>
            <a href="{{ route('soporte.solicitudes.index') }}" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold rounded-lg">
                Volver
            </a>
        </div>
    </x-slot>
    <div class="py-6">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">

        @if(session('success'))
        <div class="bg-green-50 border-2 border-green-200 rounded-xl p-4">
            <p class="text-green-800 font-semibold">{{ session('success') }}</p>
        </div>
        @endif

        @if($errors->any())
        <div class="bg-red-50 border-2 border-red-200 rounded-xl p-4">
            <p class="text-red-800 font-semibold mb-2">Error:</p>
            <ul class="list-disc list-inside text-red-700 text-sm">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <!-- Estado -->
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-slate-600 mb-2">Estado Actual</p>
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
                        {{ ucfirst($solicitud->estado) }}
                    </span>
                </div>
                <div class="flex space-x-2">
                    <button onclick="document.getElementById('cambiarEstadoModal').classList.remove('hidden')"
                            class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-lg">
                        Cambiar Estado
                    </button>
                    <button onclick="document.getElementById('eliminarModal').classList.remove('hidden')"
                            class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white font-semibold rounded-lg">
                        Eliminar
                    </button>
                </div>
            </div>

            @if($solicitud->notas_internas)
            <div class="mt-4 p-4 bg-yellow-50 border border-yellow-200 rounded-lg">
                <p class="text-sm font-semibold text-yellow-800 mb-1">Notas Internas:</p>
                <p class="text-sm text-yellow-900">{{ $solicitud->notas_internas }}</p>
            </div>
            @endif
        </div>

        <!-- Detalles de la Solicitud -->
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
            <h3 class="text-lg font-bold text-slate-800 mb-4">Detalles de la Solicitud</h3>
            
            <div class="space-y-4">
                <div>
                    <label class="text-sm font-medium text-slate-600">Título</label>
                    <p class="text-base text-slate-900 mt-1">{{ $solicitud->titulo }}</p>
                </div>

                <div>
                    <label class="text-sm font-medium text-slate-600">Categoría</label>
                    <p class="text-base text-slate-900 mt-1">{{ $solicitud->categoriaServicio->nombre }}</p>
                </div>

                <div>
                    <label class="text-sm font-medium text-slate-600">Descripción</label>
                    <p class="text-base text-slate-900 mt-1 whitespace-pre-line">{{ $solicitud->descripcion }}</p>
                </div>

                <div>
                    <label class="text-sm font-medium text-slate-600">Ubicación</label>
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
                        <p class="text-base font-bold text-green-600 mt-1">Bs. {{ number_format($solicitud->presupuesto_estimado, 2) }}</p>
                    </div>
                    @endif

                    <div>
                        <label class="text-sm font-medium text-slate-600">Postulaciones</label>
                        <p class="text-base text-slate-900 mt-1">{{ $solicitud->postulaciones_count ?? 0 }}</p>
                    </div>

                    <div>
                        <label class="text-sm font-medium text-slate-600">Prioridad</label>
                        <p class="text-base text-slate-900 mt-1">
                            @if($solicitud->prioridad == 1) Normal
                            @elseif($solicitud->prioridad == 2) Media
                            @elseif($solicitud->prioridad == 3) Alta
                            @else Urgente
                            @endif
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Información del Cliente -->
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
            <h3 class="text-lg font-bold text-slate-800 mb-4">Información del Cliente</h3>
            <div class="flex items-center">
                <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-blue-600 rounded-full flex items-center justify-center text-white font-bold text-xl mr-4">
                    {{ substr($solicitud->cliente->nombre, 0, 1) }}
                </div>
                <div>
                    <p class="font-semibold text-slate-900">{{ $solicitud->cliente->nombre_completo }}</p>
                    <p class="text-sm text-slate-600">{{ $solicitud->cliente->email }}</p>
                    <p class="text-sm text-slate-600">{{ $solicitud->cliente->telefono }}</p>
                    <p class="text-sm text-slate-600">{{ $solicitud->cliente->ciudad }}</p>
                </div>
            </div>
        </div>

        <!-- Profesional Asignado (si existe) -->
        @if($solicitud->profesionalAsignado)
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
            <h3 class="text-lg font-bold text-slate-800 mb-4">Profesional Asignado</h3>
            <div class="flex items-center">
                <div class="w-16 h-16 bg-gradient-to-br from-green-500 to-green-600 rounded-full flex items-center justify-center text-white font-bold text-xl mr-4">
                    {{ substr($solicitud->profesionalAsignado->nombre, 0, 1) }}
                </div>
                <div>
                    <p class="font-semibold text-slate-900">{{ $solicitud->profesionalAsignado->nombre_completo }}</p>
                    <p class="text-sm text-slate-600">{{ $solicitud->profesionalAsignado->email }}</p>
                    <p class="text-sm text-slate-600">{{ $solicitud->profesionalAsignado->telefono }}</p>
                    @if($solicitud->fecha_asignacion)
                    <p class="text-xs text-slate-500 mt-1">Asignado el: {{ $solicitud->fecha_asignacion->format('d/m/Y') }}</p>
                    @endif
                </div>
            </div>
        </div>
        @endif

        <!-- Postulaciones -->
        @if($solicitud->postulaciones->count() > 0)
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
            <h3 class="text-lg font-bold text-slate-800 mb-4">Postulaciones ({{ $solicitud->postulaciones->count() }})</h3>
            <div class="space-y-3">
                @foreach($solicitud->postulaciones as $postulacion)
                <div class="p-4 border rounded-lg {{ $postulacion->estado === 'aceptada' ? 'bg-green-50 border-green-200' : 'border-slate-200' }}">
                    <div class="flex items-center justify-between mb-2">
                        <p class="font-semibold text-slate-900">{{ $postulacion->profesional->nombre_completo }}</p>
                        <span class="px-3 py-1 text-xs font-semibold rounded-full 
                            {{ $postulacion->estado === 'aceptada' ? 'bg-green-100 text-green-700' : 
                               ($postulacion->estado === 'rechazada' ? 'bg-red-100 text-red-700' : 'bg-yellow-100 text-yellow-700') }}">
                            {{ ucfirst($postulacion->estado) }}
                        </span>
                    </div>
                    <p class="text-sm text-slate-600 mb-2">{{ $postulacion->mensaje }}</p>
                    <div class="flex items-center space-x-4 text-sm">
                        <span class="font-semibold text-green-600">Bs. {{ number_format($postulacion->precio_propuesto, 2) }}</span>
                        <span class="text-slate-600">{{ $postulacion->dias_estimados }} días</span>
                        <span class="text-slate-500">{{ $postulacion->created_at->diffForHumans() }}</span>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

    </div>
</div>

<!-- Modal: Cambiar Estado -->
<div id="cambiarEstadoModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-xl shadow-2xl max-w-md w-full p-6">
        <h3 class="text-xl font-bold text-slate-800 mb-4">Cambiar Estado de Solicitud</h3>
        
        <form action="{{ route('soporte.solicitudes.cambiarEstado', $solicitud->id) }}" method="POST">
            @csrf
            
            <div class="mb-4">
                <label for="estado" class="block text-sm font-medium text-slate-700 mb-2">
                    Nuevo Estado <span class="text-red-500">*</span>
                </label>
                <select id="estado" name="estado" required
                        class="w-full border-slate-300 rounded-lg">
                    <option value="publicada" {{ $solicitud->estado === 'publicada' ? 'selected' : '' }}>Publicada</option>
                    <option value="cancelada" {{ $solicitud->estado === 'cancelada' ? 'selected' : '' }}>Cancelada</option>
                    <option value="rechazada" {{ $solicitud->estado === 'rechazada' ? 'selected' : '' }}>Rechazada</option>
                </select>
            </div>

            <div class="mb-6">
                <label for="notas" class="block text-sm font-medium text-slate-700 mb-2">
                    Notas Internas (Opcional)
                </label>
                <textarea id="notas" name="notas" rows="3"
                          class="w-full border-slate-300 rounded-lg" 
                          placeholder="Motivo del cambio o información adicional...">{{ $solicitud->notas_internas }}</textarea>
            </div>

            <div class="flex justify-end space-x-3">
                <button type="button" onclick="document.getElementById('cambiarEstadoModal').classList.add('hidden')"
                        class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold rounded-lg">
                    Cancelar
                </button>
                <button type="submit" 
                        class="px-6 py-2 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-lg">
                    Guardar Cambios
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal: Eliminar Solicitud -->
<div id="eliminarModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-xl shadow-2xl max-w-md w-full p-6">
        <div class="flex items-center mb-4">
            <div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center mr-4">
                <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
            </div>
            <h3 class="text-xl font-bold text-slate-800">Eliminar Solicitud</h3>
        </div>

        <p class="text-slate-600 mb-4">
            Esta acción no se puede deshacer. La solicitud será marcada como cancelada y eliminada del sistema.
        </p>
        
        <form action="{{ route('soporte.solicitudes.destroy', $solicitud->id) }}" method="POST">
            @csrf
            @method('DELETE')
            
            <div class="mb-6">
                <label for="motivo" class="block text-sm font-medium text-slate-700 mb-2">
                    Motivo de la Eliminación <span class="text-red-500">*</span>
                </label>
                <textarea id="motivo" name="motivo" rows="4" required
                          class="w-full border-slate-300 rounded-lg" 
                          placeholder="Describe el motivo por el cual se elimina esta solicitud..."></textarea>
            </div>

            <div class="flex justify-end space-x-3">
                <button type="button" onclick="document.getElementById('eliminarModal').classList.add('hidden')"
                        class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold rounded-lg">
                    Cancelar
                </button>
                <button type="submit" 
                        class="px-6 py-2 bg-red-600 hover:bg-red-700 text-white font-semibold rounded-lg">
                    Confirmar Eliminación
                </button>
            </div>
        </form>
    </div>
</div>
</x-app-layout> 