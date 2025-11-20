<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-bold text-2xl text-slate-800 leading-tight">
                    {{ $trabajo->titulo }}
                </h2>
                <p class="text-sm text-slate-500 mt-1">
                    Código: {{ $trabajo->codigo_solicitud }}
                </p>
            </div>
            <a href="{{ route('profesional.trabajos.index') }}" 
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

            <!-- Estado del Trabajo -->
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-slate-600 mb-2">Estado del Trabajo</p>
                        @php
                            $estadoColors = [
                                'asignada' => 'bg-purple-100 text-purple-700 border-purple-200',
                                'en_proceso' => 'bg-orange-100 text-orange-700 border-orange-200',
                                'finalizada' => 'bg-green-100 text-green-700 border-green-200',
                            ];
                            $colorClass = $estadoColors[$trabajo->estado] ?? 'bg-gray-100 text-gray-700';
                        @endphp
                        <span class="px-4 py-2 inline-flex text-lg font-bold rounded-full border-2 {{ $colorClass }}">
                            {{ ucfirst(str_replace('_', ' ', $trabajo->estado)) }}
                        </span>
                    </div>

                    <!-- Acciones según estado -->
                    @if($trabajo->estado === 'asignada')
                    <form action="{{ route('profesional.trabajos.iniciar', $trabajo->id) }}" method="POST">
                        @csrf
                        <button type="submit" 
                                class="px-6 py-3 bg-orange-600 hover:bg-orange-700 text-white font-bold rounded-lg">
                            Iniciar Trabajo
                        </button>
                    </form>
                    @elseif($trabajo->estado === 'en_proceso')
                    <button onclick="document.getElementById('finalizarModal').classList.remove('hidden')"
                            class="px-6 py-3 bg-green-600 hover:bg-green-700 text-white font-bold rounded-lg">
                        Finalizar Trabajo
                    </button>
                    @endif
                </div>
            </div>

            <!-- Información del Trabajo -->
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
                <h3 class="text-lg font-bold text-slate-800 mb-4">Detalles del Trabajo</h3>
                
                <div class="space-y-4">
                    <div>
                        <label class="text-sm font-medium text-slate-600">Categoría</label>
                        <p class="text-base text-slate-900 mt-1">{{ $trabajo->categoriaServicio->nombre }}</p>
                    </div>

                    <div>
                        <label class="text-sm font-medium text-slate-600">Descripción</label>
                        <p class="text-base text-slate-900 mt-1 whitespace-pre-line">{{ $trabajo->descripcion }}</p>
                    </div>

                    <div>
                        <label class="text-sm font-medium text-slate-600">Ubicación</label>
                        <p class="text-base text-slate-900 mt-1">{{ $trabajo->direccion }}</p>
                        @if($trabajo->referencia)
                        <p class="text-sm text-slate-600 mt-1">Referencia: {{ $trabajo->referencia }}</p>
                        @endif
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        @if($trabajo->fecha_asignacion)
                        <div>
                            <label class="text-sm font-medium text-slate-600">Fecha de Asignación</label>
                            <p class="text-base text-slate-900 mt-1">{{ $trabajo->fecha_asignacion->format('d/m/Y') }}</p>
                        </div>
                        @endif

                        @if($trabajo->fecha_inicio)
                        <div>
                            <label class="text-sm font-medium text-slate-600">Fecha de Inicio</label>
                            <p class="text-base text-slate-900 mt-1">{{ $trabajo->fecha_inicio->format('d/m/Y') }}</p>
                        </div>
                        @endif

                        @if($trabajo->fecha_finalizacion)
                        <div>
                            <label class="text-sm font-medium text-slate-600">Fecha de Finalización</label>
                            <p class="text-base text-slate-900 mt-1">{{ $trabajo->fecha_finalizacion->format('d/m/Y') }}</p>
                        </div>
                        @endif

                        @if($trabajo->presupuesto_final)
                        <div>
                            <label class="text-sm font-medium text-slate-600">Presupuesto Final</label>
                            <p class="text-base font-bold text-green-600 mt-1">Bs. {{ number_format($trabajo->presupuesto_final, 2) }}</p>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Información del Cliente -->
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
                <h3 class="text-lg font-bold text-slate-800 mb-4">Información del Cliente</h3>
                <div class="flex items-center">
                    <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-blue-600 rounded-full flex items-center justify-center text-white font-bold text-xl mr-4">
                        {{ substr($trabajo->cliente->nombre, 0, 1) }}
                    </div>
                    <div>
                        <p class="font-semibold text-slate-900">{{ $trabajo->cliente->nombre_completo }}</p>
                        <p class="text-sm text-slate-600">{{ $trabajo->cliente->email }}</p>
                        <p class="text-sm text-slate-600">{{ $trabajo->cliente->telefono }}</p>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Modal para Finalizar -->
    <div id="finalizarModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-xl shadow-2xl max-w-md w-full p-6">
            <h3 class="text-xl font-bold text-slate-800 mb-4">Finalizar Trabajo</h3>
            
            <form action="{{ route('profesional.trabajos.finalizar', $trabajo->id) }}" method="POST">
                @csrf
                
                <div class="mb-4">
                    <label for="presupuesto_final" class="block text-sm font-medium text-slate-700 mb-2">
                        Costo Final (Bs.) <span class="text-red-500">*</span>
                    </label>
                    <input type="number" id="presupuesto_final" name="presupuesto_final" step="0.01" required
                           class="w-full border-slate-300 rounded-lg" placeholder="0.00">
                </div>

                <div class="mb-6">
                    <label for="notas_finalizacion" class="block text-sm font-medium text-slate-700 mb-2">
                        Notas Finales (Opcional)
                    </label>
                    <textarea id="notas_finalizacion" name="notas_finalizacion" rows="3"
                              class="w-full border-slate-300 rounded-lg" 
                              placeholder="Detalles adicionales del trabajo realizado..."></textarea>
                </div>

                <div class="flex justify-end space-x-3">
                    <button type="button" onclick="document.getElementById('finalizarModal').classList.add('hidden')"
                            class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold rounded-lg">
                        Cancelar
                    </button>
                    <button type="submit" 
                            class="px-6 py-2 bg-green-600 hover:bg-green-700 text-white font-semibold rounded-lg">
                        Confirmar Finalización
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
