<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-bold text-2xl text-slate-800 leading-tight">
                    {{ __('Crear Nueva Solicitud') }}
                </h2>
                <p class="text-sm text-slate-500 mt-1">
                    Completa el formulario para solicitar un servicio
                </p>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-8">
                <h3 class="text-lg font-semibold text-slate-800 mb-6">Detalles de la Solicitud</h3>
                
                <!-- AQUÍ ESTÁ EL CAMBIO -->
                <form action="{{ route('cliente.solicitudes.store') }}" method="POST">
                    @csrf
                    
                    <!-- Categoría -->
                    <div class="mb-6">
                        <label for="categoria_servicio_id" class="block text-sm font-medium text-slate-700 mb-2">
                            Categoría de Servicio <span class="text-red-500">*</span>
                        </label>
                        <select id="categoria_servicio_id" name="categoria_servicio_id" 
                                class="w-full border-slate-300 focus:border-blue-500 focus:ring-blue-500 rounded-lg @error('categoria_servicio_id') border-red-500 @enderror" required>
                            <option value="">Seleccione una categoría...</option>
                            @foreach($categorias as $categoria)
                                <option value="{{ $categoria->id }}" {{ old('categoria_servicio_id') == $categoria->id ? 'selected' : '' }}>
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
                               value="{{ old('titulo') }}" required>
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
                                  placeholder="Describe el trabajo que necesitas..." required>{{ old('descripcion') }}</textarea>
                        @error('descripcion')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Dirección -->
                    <div class="mb-6">
                        <label for="direccion" class="block text-sm font-medium text-slate-700 mb-2">
                            Dirección del Servicio <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="direccion" name="direccion" 
                               class="w-full border-slate-300 focus:border-blue-500 focus:ring-blue-500 rounded-lg @error('direccion') border-red-500 @enderror"
                               placeholder="Calle, número, zona" 
                               value="{{ old('direccion') }}" required>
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
                               class="w-full border-slate-300 focus:border-blue-500 focus:ring-blue-500 rounded-lg"
                               placeholder="Ej: Cerca del mercado, edificio color azul"
                               value="{{ old('referencia') }}">
                    </div>

                    <!-- Fecha Requerida -->
                    <div class="mb-6">
                        <label for="fecha_requerida" class="block text-sm font-medium text-slate-700 mb-2">
                            Fecha Requerida <span class="text-red-500">*</span>
                        </label>
                        <input type="date" id="fecha_requerida" name="fecha_requerida" 
                               class="w-full border-slate-300 focus:border-blue-500 focus:ring-blue-500 rounded-lg @error('fecha_requerida') border-red-500 @enderror"
                               min="{{ date('Y-m-d') }}" 
                               value="{{ old('fecha_requerida') }}" required>
                        @error('fecha_requerida')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Hora Preferida -->
                    <div class="mb-6">
                        <label for="hora_preferida" class="block text-sm font-medium text-slate-700 mb-2">
                            Hora Preferida <span class="text-slate-500 text-xs">(Opcional)</span>
                        </label>
                        <input type="time" id="hora_preferida" name="hora_preferida" 
                               class="w-full border-slate-300 focus:border-blue-500 focus:ring-blue-500 rounded-lg"
                               value="{{ old('hora_preferida') }}">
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
                                   class="w-full pl-12 border-slate-300 focus:border-blue-500 focus:ring-blue-500 rounded-lg"
                                   placeholder="0.00"
                                   value="{{ old('presupuesto_estimado') }}">
                        </div>
                        <p class="mt-1 text-xs text-slate-500">
                            Este es solo un estimado. El costo final se acordará con el profesional
                        </p>
                    </div>

                    <!-- Errores Generales -->
                    @if($errors->any())
                        <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-lg">
                            <p class="text-sm font-semibold text-red-800 mb-2">Por favor corrige los siguientes errores:</p>
                            <ul class="list-disc list-inside text-sm text-red-600">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <!-- Botones -->
                    <div class="flex items-center justify-end space-x-3 pt-6 border-t">
                        <a href="{{ route('cliente.solicitudes.index') }}" 
                           class="px-6 py-3 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold rounded-lg transition-all">
                            Cancelar
                        </a>
                        <button type="submit" 
                                class="px-8 py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg transition-all shadow-md hover:shadow-lg flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                            </svg>
                            Crear Solicitud
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
