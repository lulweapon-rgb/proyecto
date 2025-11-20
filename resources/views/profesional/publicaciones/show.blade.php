<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-bold text-2xl text-slate-800 leading-tight">
                    {{ $publicacion->titulo }}
                </h2>
                <p class="text-sm text-slate-500 mt-1">
                    Código: {{ $publicacion->codigo_solicitud }}
                </p>
            </div>
            <a href="{{ route('profesional.publicaciones.index') }}" 
               class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold rounded-lg">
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

            @if(session('error'))
            <div class="bg-red-50 border-2 border-red-200 rounded-xl p-4">
                <p class="text-red-800 font-semibold">{{ session('error') }}</p>
            </div>
            @endif

            <!-- Estado de Postulación -->
            @if($yaPostulo)
            <div class="bg-blue-50 border-2 border-blue-200 rounded-xl p-6">
                <div class="flex items-center">
                    <svg class="w-8 h-8 text-blue-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <div>
                        <p class="font-bold text-blue-900">Ya postulaste a esta publicación</p>
                        <p class="text-sm text-blue-700">Puedes ver el estado en tu sección de postulaciones</p>
                    </div>
                </div>
            </div>
            @endif

            <!-- Información del Servicio -->
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
                <h3 class="text-lg font-bold text-slate-800 mb-4">Detalles del Servicio</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="text-sm font-medium text-slate-600">Categoría</label>
                        <p class="text-base text-slate-900 mt-1">{{ $publicacion->categoriaServicio->nombre }}</p>
                    </div>

                    <div>
                        <label class="text-sm font-medium text-slate-600">Fecha Requerida</label>
                        <p class="text-base text-slate-900 mt-1">{{ $publicacion->fecha_requerida->format('d/m/Y') }}</p>
                    </div>

                    @if($publicacion->presupuesto_estimado)
                    <div>
                        <label class="text-sm font-medium text-slate-600">Presupuesto Estimado</label>
                        <p class="text-base font-bold text-green-600 mt-1">Bs. {{ number_format($publicacion->presupuesto_estimado, 2) }}</p>
                    </div>
                    @endif

                    <div>
                        <label class="text-sm font-medium text-slate-600">Postulaciones</label>
                        <p class="text-base text-slate-900 mt-1">{{ $publicacion->postulaciones_count }} profesionales</p>
                    </div>
                </div>

                <div class="mt-6">
                    <label class="text-sm font-medium text-slate-600">Descripción</label>
                    <p class="text-base text-slate-900 mt-2 whitespace-pre-line">{{ $publicacion->descripcion }}</p>
                </div>

                <div class="mt-6">
                    <label class="text-sm font-medium text-slate-600">Ubicación</label>
                    <p class="text-base text-slate-900 mt-1">{{ $publicacion->direccion }}</p>
                    @if($publicacion->referencia)
                    <p class="text-sm text-slate-600 mt-1">Referencia: {{ $publicacion->referencia }}</p>
                    @endif
                </div>
            </div>

            <!-- Información del Cliente -->
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
                <h3 class="text-lg font-bold text-slate-800 mb-4">Información del Cliente</h3>
                <div class="flex items-center">
                    <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-blue-600 rounded-full flex items-center justify-center text-white font-bold text-xl mr-4">
                        {{ substr($publicacion->cliente->nombre, 0, 1) }}
                    </div>
                    <div>
                        <p class="font-semibold text-slate-900">{{ $publicacion->cliente->nombre_completo }}</p>
                        <p class="text-sm text-slate-600">{{ $publicacion->cliente->ciudad }}</p>
                    </div>
                </div>
            </div>

            <!-- Formulario de Postulación -->
            @if(!$yaPostulo)
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
                <h3 class="text-lg font-bold text-slate-800 mb-4">Enviar Postulación</h3>
                
                <form action="{{ route('profesional.postulaciones.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="publicacion_id" value="{{ $publicacion->id }}">

                    <!-- Mensaje -->
                    <div class="mb-4">
                        <label for="mensaje" class="block text-sm font-medium text-slate-700 mb-2">
                            Mensaje de Presentación <span class="text-red-500">*</span>
                        </label>
                        <textarea id="mensaje" name="mensaje" rows="4" required
                                  class="w-full border-slate-300 focus:border-blue-500 focus:ring-blue-500 rounded-lg @error('mensaje') border-red-500 @enderror"
                                  placeholder="Describe tu experiencia y por qué eres el mejor candidato...">{{ old('mensaje') }}</textarea>
                        @error('mensaje')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Precio y Días -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                        <div>
                            <label for="precio_propuesto" class="block text-sm font-medium text-slate-700 mb-2">
                                Precio Propuesto (Bs.) <span class="text-red-500">*</span>
                            </label>
                            <input type="number" id="precio_propuesto" name="precio_propuesto" step="0.01" required
                                   class="w-full border-slate-300 focus:border-blue-500 focus:ring-blue-500 rounded-lg @error('precio_propuesto') border-red-500 @enderror"
                                   placeholder="0.00" value="{{ old('precio_propuesto') }}">
                            @error('precio_propuesto')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="dias_estimados" class="block text-sm font-medium text-slate-700 mb-2">
                                Días Estimados <span class="text-red-500">*</span>
                            </label>
                            <input type="number" id="dias_estimados" name="dias_estimados" required
                                   class="w-full border-slate-300 focus:border-blue-500 focus:ring-blue-500 rounded-lg @error('dias_estimados') border-red-500 @enderror"
                                   placeholder="1" value="{{ old('dias_estimados') }}" min="1">
                            @error('dias_estimados')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    @if($errors->any())
                    <div class="mb-4 p-4 bg-red-50 border border-red-200 rounded-lg">
                        <p class="text-sm font-semibold text-red-800">Por favor corrige los errores</p>
                    </div>
                    @endif

                    <button type="submit" 
                            class="w-full px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-lg transition-all flex items-center justify-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                        </svg>
                        Enviar Postulación
                    </button>
                </form>
            </div>
            @endif

        </div>
    </div>
</x-app-layout>
