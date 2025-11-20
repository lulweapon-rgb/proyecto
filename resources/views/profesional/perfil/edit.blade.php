<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-bold text-2xl text-slate-800 leading-tight">
                    {{ __('Mi Perfil Profesional') }}
                </h2>
                <p class="text-sm text-slate-500 mt-1">
                    Actualiza tu información profesional
                </p>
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

            <!-- Estadísticas del Perfil -->
            <div class="bg-gradient-to-r from-green-600 via-green-700 to-emerald-700 rounded-2xl shadow-xl p-8 text-white">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-2xl font-bold mb-2">{{ auth()->user()->nombre_completo }}</h3>
                        <div class="flex items-center space-x-6 text-sm">
                            <div class="flex items-center">
                                <svg class="w-5 h-5 mr-2 text-yellow-300" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                </svg>
                                <span class="font-semibold">{{ $profesional->calificacion_promedio ?? '0.0' }}</span>
                            </div>
                            <div class="flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <span>{{ $profesional->trabajos_completados ?? 0 }} trabajos</span>
                            </div>
                            <div>
                                @if($profesional->verificado)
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
                    <div class="hidden lg:block w-24 h-24 bg-white/10 backdrop-blur-sm rounded-2xl flex items-center justify-center">
                        <svg class="w-16 h-16 text-white/80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Formulario de Perfil -->
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-8">
                <h3 class="text-lg font-semibold text-slate-800 mb-6">Información Profesional</h3>
                
                <form action="{{ route('profesional.perfil.update') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <!-- Nivel Educativo -->
                    <div class="mb-6">
                        <label for="nivel_educativo" class="block text-sm font-medium text-slate-700 mb-2">
                            Nivel Educativo
                        </label>
                        <select id="nivel_educativo" name="nivel_educativo" 
                            class="w-full border-slate-300 focus:border-green-500 focus:ring-green-500 rounded-lg @error('nivel_educativo') border-red-500 @enderror">
                        <option value="">Seleccione...</option>
                        <option value="primaria" {{ old('nivel_educativo', $profesional->nivel_educativo) == 'primaria' ? 'selected' : '' }}>Primaria</option>
                        <option value="secundaria" {{ old('nivel_educativo', $profesional->nivel_educativo) == 'secundaria' ? 'selected' : '' }}>Secundaria</option>
                        <option value="tecnico" {{ old('nivel_educativo', $profesional->nivel_educativo) == 'tecnico' ? 'selected' : '' }}>Técnico</option>
                        <option value="universitario" {{ old('nivel_educativo', $profesional->nivel_educativo) == 'universitario' ? 'selected' : '' }}>Universitario</option>
                        <option value="posgrado" {{ old('nivel_educativo', $profesional->nivel_educativo) == 'posgrado' ? 'selected' : '' }}>Posgrado</option>
                    </select>

                        @error('nivel_educativo')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Título Profesional -->
                    <div class="mb-6">
                        <label for="titulo_profesional" class="block text-sm font-medium text-slate-700 mb-2">
                            Título o Certificación Profesional
                        </label>
                        <input type="text" id="titulo_profesional" name="titulo_profesional" 
                               class="w-full border-slate-300 focus:border-green-500 focus:ring-green-500 rounded-lg @error('titulo_profesional') border-red-500 @enderror"
                               placeholder="Ej: Electricista Certificado, Plomero Profesional"
                               value="{{ old('titulo_profesional', $profesional->titulo_profesional) }}">
                        @error('titulo_profesional')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                        <p class="mt-1 text-xs text-slate-500">
                            Ingresa tus títulos o certificaciones principales
                        </p>
                    </div>

                    <!-- Años de Experiencia -->
                    <div class="mb-6">
                        <label for="años_experiencia" class="block text-sm font-medium text-slate-700 mb-2">
                            Años de Experiencia
                        </label>
                        <input type="number" id="años_experiencia" name="años_experiencia" min="0" max="50"
                               class="w-full border-slate-300 focus:border-green-500 focus:ring-green-500 rounded-lg @error('años_experiencia') border-red-500 @enderror"
                               placeholder="0"
                               value="{{ old('años_experiencia', $profesional->años_experiencia) }}">
                        @error('años_experiencia')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Especialidades -->
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-slate-700 mb-2">
                            Especialidades
                        </label>
                        <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                            @php
                                // Asegurarse de que especialidades es un array
                                $especialidadesActuales = old('especialidades', $profesional->especialidades ?? []);
                                
                                // Si no es un array, intentar decodificar
                                if (is_string($especialidadesActuales)) {
                                    $especialidadesActuales = json_decode($especialidadesActuales, true) ?? [];
                                }
                                
                                // Asegurarse de que es un array
                                if (!is_array($especialidadesActuales)) {
                                    $especialidadesActuales = [];
                                }
                                
                                $especialidadesDisponibles = [
                                    'Instalaciones Eléctricas',
                                    'Plomería',
                                    'Carpintería',
                                    'Pintura',
                                    'Albañilería',
                                    'Cerrajería',
                                    'Jardinería',
                                    'Limpieza',
                                    'Reparaciones Generales',
                                    'Construcción',
                                    'Remodelaciones',
                                    'Instalación de Electrodomésticos',
                                ];
                            @endphp
                            @foreach($especialidadesDisponibles as $esp)
                            <label class="flex items-center p-3 border-2 border-slate-200 rounded-lg cursor-pointer hover:border-green-300 hover:bg-green-50 transition-all">
                                <input type="checkbox" name="especialidades[]" value="{{ $esp }}"
                                    class="w-4 h-4 text-green-600 focus:ring-green-500 border-slate-300 rounded"
                                    {{ in_array($esp, $especialidadesActuales) ? 'checked' : '' }}>
                                <span class="ml-2 text-sm text-slate-700">{{ $esp }}</span>
                            </label>
                            @endforeach
                        </div>
                        @error('especialidades')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                        <p class="mt-2 text-xs text-slate-500">
                            Selecciona todas las especialidades en las que tienes experiencia
                        </p>
                    </div>


                    <!-- Disponibilidad -->
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-slate-700 mb-2">
                            Estado de Disponibilidad
                        </label>
                        <div class="flex items-center space-x-6">
                            <label class="flex items-center p-4 border-2 rounded-lg cursor-pointer transition-all {{ old('disponible', $profesional->disponible) ? 'border-green-500 bg-green-50' : 'border-slate-200' }}">
                                <input type="radio" name="disponible" value="1" 
                                       class="w-4 h-4 text-green-600 focus:ring-green-500"
                                       {{ old('disponible', $profesional->disponible) ? 'checked' : '' }} required>
                                <div class="ml-3">
                                    <span class="block text-sm font-semibold text-slate-900">Disponible</span>
                                    <span class="block text-xs text-slate-600">Puedes recibir nuevas solicitudes</span>
                                </div>
                            </label>

                            <label class="flex items-center p-4 border-2 rounded-lg cursor-pointer transition-all {{ !old('disponible', $profesional->disponible) && old('disponible') !== null ? 'border-red-500 bg-red-50' : 'border-slate-200' }}">
                                <input type="radio" name="disponible" value="0" 
                                       class="w-4 h-4 text-red-600 focus:ring-red-500"
                                       {{ !old('disponible', $profesional->disponible) && old('disponible') !== null ? 'checked' : '' }}>
                                <div class="ml-3">
                                    <span class="block text-sm font-semibold text-slate-900">No Disponible</span>
                                    <span class="block text-xs text-slate-600">No aparecerás en búsquedas</span>
                                </div>
                            </label>
                        </div>
                        @error('disponible')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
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
                        <a href="{{ route('dashboard') }}" 
                           class="px-6 py-3 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold rounded-lg transition-all">
                            Cancelar
                        </a>
                        <button type="submit" 
                                class="px-8 py-3 bg-green-600 hover:bg-green-700 text-white font-semibold rounded-lg transition-all shadow-md hover:shadow-lg flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            Guardar Cambios
                        </button>
                    </div>
                </form>
            </div>

            <!-- Información Adicional -->
            <div class="bg-blue-50 border-2 border-blue-200 rounded-xl p-6">
                <div class="flex items-start">
                    <svg class="w-6 h-6 text-blue-600 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <div>
                        <h4 class="font-semibold text-blue-900 mb-2">Consejos para tu perfil</h4>
                        <ul class="text-sm text-blue-800 space-y-1">
                            <li>• Completa toda tu información para aparecer en más búsquedas</li>
                            <li>• Mantén actualizada tu disponibilidad</li>
                            <li>• Sé específico con tus especialidades</li>
                            <li>• Tu calificación mejora con cada trabajo completado</li>
                        </ul>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
