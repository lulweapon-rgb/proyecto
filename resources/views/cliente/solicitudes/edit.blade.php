<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-bold text-2xl text-slate-800 leading-tight">
                    {{ __('Editar Solicitud') }}
                </h2>
                <p class="text-sm text-slate-500 mt-1">
                    Código: {{ $solicitud->codigo_solicitud }}
                </p>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-8">
                
                <!-- Alerta de Estado -->
                <div class="mb-6 p-4 bg-blue-50 border-2 border-blue-200 rounded-xl">
                    <div class="flex items-start">
                        <svg class="w-6 h-6 text-blue-600 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <div>
                            <p class="text-sm font-semibold text-blue-800">Solo puedes editar solicitudes en estado "Pendiente" o "Publicada"</p>
                            <p class="text-xs text-blue-600 mt-1">Los cambios se aplicarán inmediatamente</p>
                        </div>
                    </div>
                </div>

                <h3 class="text-lg font-semibold text-slate-800 mb-6">Actualizar Información</h3>
                
                <form action="{{ route('cliente.solicitudes.update', $solicitud->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <!-- Categoría -->
                    <div class="mb-6">
                        <label for="categoria_servicio_id" class="block text-sm font-medium text-slate-700 mb-2">
                            Categoría de Servicio <span class="text-red-500">*</span>
                        </label>
                        <select id="categoria_servicio_id" name="categoria_servicio_id" 
                                class="w-full border-slate-300 focus:border-blue-500 focus:ring-blue-500 rounded-lg @error('categoria_servicio_id') border-red-500 @enderror" required>
                            <option value="">Seleccione una categoría...</option>
                            @foreach($categorias as $categoria)
                                <option value="{{ $categoria->id }}" {{ old('categoria_servicio_id', $solicitud->categoria_servicio_id) == $categoria->id ? 'selected' : '' }}>
                                    {{ $categoria->nombre }}
                                </option>
                            @endforeach
                        </select>
                        @error('categoria_servicio_id')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Título -->
                    <div class="mb-6">
                        <label for="titulo" class="block text-sm font-medium text-slate-700 mb-2">
                            Título del Servicio <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="titulo" name="titulo" 
                               class="w-full border-slate-300 focus:border-blue-500 focus:ring-blue-500 rounded-lg @error('titulo') border-red-500 @enderror"
                               placeholder="Ej: Reparación de tubería en baño" 
                               value="{{ old('titulo', $solicitud->titulo) }}" required>
                        @error('titulo')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Descripción -->
                    <div class="mb-6">
                        <label for="descripcion" class="block text-sm font-medium text-slate-700 mb-2">
                            Descripción Detallada <span class="text-red-500">*</span>
                        </label>
                        <textarea id="descripcion" name="descripcion" rows="5"
                                  class="w-full border-slate-300 focus:border-blue-500 focus:ring-blue-500 rounded-lg @error('descripcion') border-red-500 @enderror"
                                  placeholder="Describe el trabajo que necesitas..." required>{{ old('descripcion', $solicitud->descripcion) }}</textarea>
                        @error('descripcion')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                        <p class="mt-1 text-xs text-slate-500">
                            Sé lo más específico posible para recibir mejores propuestas
                        </p>
                    </div>

                    <!-- Dirección -->
                    <div class="mb-6">
                        <label for="direccion" class="block text-sm font-medium text-slate-700 mb-2">
                            Dirección del Servicio <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="direccion" name="direccion" 
                               class="w-full border-slate-300 focus:border-blue-500 focus:ring-blue-500 rounded-lg @error('direccion') border-red-500 @enderror"
                               placeholder="Calle, número, zona" 
                               value="{{ old('direccion', $solicitud->direccion) }}" required>
                        @error('direccion')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Referencia -->
                    <div class="mb-6">
                        <label for="referencia" class="block text-sm font-medium text-slate-700 mb-2">
                            Referencia <span class="text-slate-500 text-xs">(Opcional)</span>
                        </label>
                        <input type="text" id="referencia" name="referencia" 
                               class="w-full border-slate-300 focus:border-blue-500 focus:ring-blue-500 rounded-lg @error('referencia') border-red-500 @enderror"
                               placeholder="Ej: Cerca del mercado, edificio color azul"
                               value="{{ old('referencia', $solicitud->referencia) }}">
                        @error('referencia')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Fecha y Hora -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div>
                            <label for="fecha_requerida" class="block text-sm font-medium text-slate-700 mb-2">
                                Fecha Requerida <span class="text-red-500">*</span>
                            </label>
                            <input type="date" id="fecha_requerida" name="fecha_requerida" 
                                   class="w-full border-slate-300 focus:border-blue-500 focus:ring-blue-500 rounded-lg @error('fecha_requerida') border-red-500 @enderror"
                                   min="{{ date('Y-m-d') }}" 
                                   value="{{ old('fecha_requerida', $solicitud->fecha_requerida->format('Y-m-d')) }}" required>
                            @error('fecha_requerida')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="hora_preferida" class="block text-sm font-medium text-slate-700 mb-2">
                                Hora Preferida <span class="text-slate-500 text-xs">(Opcional)</span>
                            </label>
                            <input type="time" id="hora_preferida" name="hora_preferida" 
                                   class="w-full border-slate-300 focus:border-blue-500 focus:ring-blue-500 rounded-lg @error('hora_preferida') border-red-500 @enderror"
                                   value="{{ old('hora_preferida', $solicitud->hora_preferida ? date('H:i', strtotime($solicitud->hora_preferida)) : '') }}">
                            @error('hora_preferida')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Presupuesto Estimado -->
                    <div class="mb-6">
                        <label for="presupuesto_estimado" class="block text-sm font-medium text-slate-700 mb-2">
                            Presupuesto Estimado (Bs.) <span class="text-slate-500 text-xs">(Opcional)</span>
                        </label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-500 font-semibold">
                                Bs.
                            </span>
                            <input type="number" id="presupuesto_estimado" name="presupuesto_estimado" step="0.01" min="0"
                                   class="w-full pl-12 border-slate-300 focus:border-blue-500 focus:ring-blue-500 rounded-lg @error('presupuesto_estimado') border-red-500 @enderror"
                                   placeholder="0.00"
                                   value="{{ old('presupuesto_estimado', $solicitud->presupuesto_estimado) }}">
                        </div>
                        @error('presupuesto_estimado')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                        <p class="mt-1 text-xs text-slate-500">
                            Este es solo un estimado. El costo final se acordará con el profesional
                        </p>
                    </div>

                    <!-- Errores Generales -->
                    @if($errors->has('error'))
                        <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-lg">
                            <p class="text-sm text-red-600">{{ $errors->first('error') }}</p>
                        </div>
                    @endif

                    <!-- Información Adicional -->
                    <div class="mb-6 p-4 bg-slate-50 rounded-lg">
                        <h4 class="text-sm font-semibold text-slate-700 mb-2">Información Actual</h4>
                        <div class="grid grid-cols-2 gap-4 text-sm">
                            <div>
                                <span class="text-slate-600">Estado:</span>
                                <span class="ml-2 font-semibold text-slate-900">{{ ucfirst($solicitud->estado) }}</span>
                            </div>
                            <div>
                                <span class="text-slate-600">Creada:</span>
                                <span class="ml-2 font-semibold text-slate-900">{{ $solicitud->created_at->format('d/m/Y H:i') }}</span>
                            </div>
                            @if($solicitud->postulaciones_count > 0)
                            <div>
                                <span class="text-slate-600">Postulaciones:</span>
                                <span class="ml-2 font-semibold text-blue-600">{{ $solicitud->postulaciones_count }}</span>
                            </div>
                            @endif
                        </div>
                    </div>

                    <!-- Botones -->
                    <div class="flex items-center justify-between pt-6 border-t">
                        <a href="{{ route('cliente.solicitudes.show', $solicitud->id) }}" 
                           class="px-6 py-3 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold rounded-lg transition-all">
                            Cancelar
                        </a>
                        
                        <div class="flex items-center space-x-3">
                            @if($solicitud->estado === 'pendiente')
                            <form action="{{ route('cliente.solicitudes.destroy', $solicitud->id) }}" method="POST" 
                                  onsubmit="return confirm('¿Estás seguro de que deseas cancelar esta solicitud?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        class="px-6 py-3 bg-red-100 hover:bg-red-200 text-red-700 font-semibold rounded-lg transition-all">
                                    Cancelar Solicitud
                                </button>
                            </form>
                            @endif
                            
                            <button type="submit" 
                                    class="px-8 py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg transition-all shadow-md hover:shadow-lg flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                                Guardar Cambios
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Historial de Cambios (Opcional - para futuro) -->
            <div class="mt-6 bg-white rounded-xl shadow-sm border border-slate-200 p-6">
                <h3 class="text-lg font-semibold text-slate-800 mb-4 flex items-center">
                    <svg class="w-5 h-5 mr-2 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Historial de Cambios
                </h3>
                <div class="text-center py-8">
                    <svg class="w-16 h-16 text-slate-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <p class="text-slate-500 text-sm">No hay cambios registrados aún</p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
