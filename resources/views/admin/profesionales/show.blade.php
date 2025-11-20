<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Perfil del Profesional
            </h2>
            <a href="{{ route('welcome') }}" 
               class="inline-flex items-center px-4 py-2 bg-slate-600 text-white rounded-lg hover:bg-slate-700 transition">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Volver
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-8">
                    <!-- Cabecera del perfil -->
                    <div class="flex flex-col md:flex-row items-start gap-6 mb-8">
                        <!-- Foto de perfil -->
                        <div class="relative">
                            <img src="{{ $profesional->foto_perfil ?? asset('images/default-profile.png') }}" 
                                 alt="{{ $profesional->nombre }}"
                                 class="w-32 h-32 rounded-full object-cover border-4 border-slate-200 shadow-lg">
                            <div class="absolute -bottom-2 -right-2 bg-green-500 w-8 h-8 rounded-full border-4 border-white"></div>
                        </div>
                        
                        <!-- Información principal -->
                        <div class="flex-1">
                            <h1 class="text-3xl font-bold text-slate-900 mb-2">
                                {{ $profesional->nombre }} {{ $profesional->apellido_paterno }} {{ $profesional->apellido_materno }}
                            </h1>
                            
                            @if($profesional->profesional)
                                <p class="text-xl text-blue-600 font-semibold mb-4">
                                    {{ $profesional->profesional->titulo_profesional ?? 'Profesional' }}
                                </p>
                                
                                <!-- Información de contacto -->
                                <div class="space-y-3 mb-6">
                                    <div class="flex items-center gap-3 text-slate-700">
                                        <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                        </svg>
                                        <span>{{ $profesional->email }}</span>
                                    </div>
                                    
                                    @if($profesional->celular)
                                    <div class="flex items-center gap-3 text-slate-700">
                                        <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                        </svg>
                                        <span>{{ $profesional->celular }}</span>
                                    </div>
                                    @endif
                                    
                                    <div class="flex items-center gap-3 text-slate-700">
                                        <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                        </svg>
                                        <span>Nivel Educativo: {{ ucfirst($profesional->profesional->nivel_educativo ?? 'N/A') }}</span>
                                    </div>
                                </div>

                                <!-- Calificación -->
                                <div class="flex items-center gap-2 mb-4">
                                    <div class="flex items-center gap-1">
                                        @for($i = 1; $i <= 5; $i++)
                                            <svg class="w-5 h-5 {{ $i <= 4 ? 'text-yellow-400' : 'text-slate-300' }}" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                            </svg>
                                        @endfor
                                    </div>
                                    <span class="text-slate-600 font-medium">4.0 (23 reseñas)</span>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Sección de detalles adicionales -->
                    @if($profesional->profesional)
                    <div class="border-t border-slate-200 pt-6">
                        <h2 class="text-xl font-semibold text-slate-900 mb-4">Información Profesional</h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="bg-slate-50 p-4 rounded-lg">
                                <h3 class="font-semibold text-slate-700 mb-2">Experiencia</h3>
                                <p class="text-slate-600">Más de 5 años de experiencia</p>
                            </div>
                            <div class="bg-slate-50 p-4 rounded-lg">
                                <h3 class="font-semibold text-slate-700 mb-2">Disponibilidad</h3>
                                <p class="text-slate-600">Lunes a Sábado</p>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>