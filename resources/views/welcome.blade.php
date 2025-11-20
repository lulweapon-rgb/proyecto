<x-app-layout :sidebar="false">

<div class="min-h-screen bg-gradient-to-br from-slate-50 to-slate-100">
    
    <!-- Hero Section -->
    <div class="bg-white shadow-sm border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="flex flex-col lg:flex-row items-center justify-between gap-6">
                
                <!-- Logo y título -->
                <div class="flex items-center gap-4">
                    <div class="bg-gradient-to-br from-blue-600 to-blue-700 p-4 rounded-xl shadow-lg">
                        <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-3xl font-bold text-slate-900">SISWORK</h1>
                        <p class="text-slate-600">Conectamos Profesionales con Clientes</p>
                    </div>
                </div>

                <!-- Botones de autenticación -->
                <div class="flex items-center gap-3">
                    @guest
                        <a href="{{ route('login') }}" 
                           class="inline-flex items-center px-6 py-2.5 bg-white border border-slate-300 rounded-lg font-medium text-slate-700 hover:bg-slate-50 hover:border-slate-400 transition-all duration-200 shadow-sm">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                            </svg>
                            Iniciar Sesión
                        </a>
                        <a href="{{ route('register') }}" 
                           class="inline-flex items-center px-6 py-2.5 bg-gradient-to-r from-blue-600 to-blue-700 rounded-lg font-medium text-white hover:from-blue-700 hover:to-blue-800 transition-all duration-200 shadow-md hover:shadow-lg">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                            </svg>
                            Registrarse
                        </a>
                    @else
                        <a href="{{ route('dashboard') }}" 
                           class="inline-flex items-center px-6 py-2.5 bg-gradient-to-r from-slate-700 to-slate-800 rounded-lg font-medium text-white hover:from-slate-800 hover:to-slate-900 transition-all duration-200 shadow-md">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                            </svg>
                            Dashboard
                        </a>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" 
                                    class="inline-flex items-center px-6 py-2.5 bg-white border border-red-300 rounded-lg font-medium text-red-600 hover:bg-red-50 hover:border-red-400 transition-all duration-200 shadow-sm">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                </svg>
                                Cerrar Sesión
                            </button>
                        </form>
                    @endguest
                </div>

            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">

        <!-- Estadísticas -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
            <!-- Total Profesionales -->
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 hover:shadow-md transition-shadow duration-200">
                <div class="flex items-center justify-between mb-4">
                    <div class="bg-blue-100 p-3 rounded-lg">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                    </div>
                    <span class="text-xs font-medium text-slate-500 bg-slate-100 px-3 py-1 rounded-full">Total</span>
                </div>
                <h3 class="text-sm font-medium text-slate-600 mb-1">Total Profesionales</h3>
                <p class="text-3xl font-bold text-slate-900">{{ $stats['total_profesionales'] }}</p>
                <div class="mt-3 flex items-center text-sm">
                    <svg class="w-4 h-4 text-green-500 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                    </svg>
                    <span class="text-green-600 font-medium">+12%</span>
                    <span class="text-slate-500 ml-2">este mes</span>
                </div>
            </div>

            <!-- Profesionales Activos -->
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 hover:shadow-md transition-shadow duration-200">
                <div class="flex items-center justify-between mb-4">
                    <div class="bg-green-100 p-3 rounded-lg">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <span class="text-xs font-medium text-green-600 bg-green-100 px-3 py-1 rounded-full">Activos</span>
                </div>
                <h3 class="text-sm font-medium text-slate-600 mb-1">Profesionales Activos</h3>
                <p class="text-3xl font-bold text-green-600">{{ $stats['profesionales_activos'] }}</p>
                <div class="mt-3 flex items-center text-sm">
                    <div class="w-full bg-slate-100 rounded-full h-2">
<div class="bg-green-600 h-2 rounded-full" style="width: {{ $stats['total_profesionales'] > 0 ? ($stats['profesionales_activos'] / $stats['total_profesionales']) * 100 : 0 }}%"></div>                    </div>
                </div>
            </div>

            <!-- Servicios Disponibles -->
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 hover:shadow-md transition-shadow duration-200">
                <div class="flex items-center justify-between mb-4">
                    <div class="bg-purple-100 p-3 rounded-lg">
                        <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <span class="text-xs font-medium text-purple-600 bg-purple-100 px-3 py-1 rounded-full">En línea</span>
                </div>
                <h3 class="text-sm font-medium text-slate-600 mb-1">Servicios Disponibles</h3>
                <p class="text-3xl font-bold text-slate-900">24/7</p>
                <div class="mt-3 flex items-center text-sm text-slate-500">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    Atención continua
                </div>
            </div>
        </div>

        <!-- Listado de Profesionales -->
        <section>
            <div class="flex items-center justify-between mb-8">
                <div>
                    <h2 class="text-2xl font-bold text-slate-900 mb-1">Profesionales Destacados</h2>
                    <p class="text-slate-600">Encuentra al experto perfecto para tu proyecto</p>
                </div>
                <div class="flex items-center gap-2 bg-white px-4 py-2 rounded-lg border border-slate-200 shadow-sm">
                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    <input type="text" placeholder="Buscar profesionales..." class="border-0 focus:ring-0 text-sm bg-transparent w-48">
                </div>
            </div>

            @if ($profesionales->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach ($profesionales as $profesional)
                        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 hover:shadow-md hover:border-blue-300 transition-all duration-200 group">
                            <!-- Header del perfil -->
                            <div class="flex items-start gap-4 mb-4">
                                <div class="relative">
                                    <img src="{{ $profesional->foto_perfil ?? asset('images/default-profile.png') }}" 
                                         alt="Foto de {{ $profesional->nombre }}" 
                                         class="w-16 h-16 rounded-full object-cover border-2 border-slate-200 group-hover:border-blue-500 transition-colors">
                                    <div class="absolute -bottom-1 -right-1 bg-green-500 w-5 h-5 rounded-full border-2 border-white"></div>
                                </div>
                                <div class="flex-1">
                                    <h3 class="font-semibold text-lg text-slate-900 group-hover:text-blue-600 transition-colors">
                                        {{ $profesional->nombre }} {{ $profesional->apellido_paterno }}
                                    </h3>
                                    @if ($profesional->profesional)
                                        <p class="text-sm text-slate-600 font-medium">
                                            {{ $profesional->profesional->titulo_profesional ?? 'Profesional' }}
                                        </p>
                                    @endif
                                </div>
                            </div>

                            <!-- Información adicional -->
                            @if ($profesional->profesional)
                                <div class="space-y-2 mb-4">
                                    <div class="flex items-center gap-2 text-sm text-slate-600">
                                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                        </svg>
                                        <span>{{ ucfirst($profesional->profesional->nivel_educativo ?? 'N/A') }}</span>
                                    </div>
                                    
                                    <!-- Calificación -->
                                    <div class="flex items-center gap-1">
                                        @for($i = 1; $i <= 5; $i++)
                                            <svg class="w-4 h-4 {{ $i <= 4 ? 'text-yellow-400' : 'text-slate-300' }}" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                            </svg>
                                        @endfor
                                        <span class="text-sm text-slate-600 ml-2">(4.0)</span>
                                    </div>
                                </div>
                            @endif

                            <!-- Botón de acción -->
                            @auth
                                <a href="{{ route('profesionales.show', $profesional->id) }}" 
                                   class="w-full mt-4 px-4 py-2.5 bg-gradient-to-r from-blue-600 to-blue-700 text-white rounded-lg font-medium hover:from-blue-700 hover:to-blue-800 transition-all duration-200 shadow-sm hover:shadow group-hover:scale-[1.02] transform block text-center">
                                    Ver Perfil
                                </a>
                            @else
                                <a href="{{ route('login') }}" 
                                   class="w-full mt-4 px-4 py-2.5 bg-gradient-to-r from-gray-600 to-gray-700 text-white rounded-lg font-medium hover:from-blue-700 hover:to-blue-800 transition-all duration-200 shadow-sm hover:shadow group-hover:scale-[1.02] transform block text-center">
                                    Iniciar Sesión para Ver Perfil
                                </a>
                            @endauth
                        </div>
                    @endforeach
                </div>

                <!-- Paginación -->
                <div class="mt-8 flex justify-center">
                    {{ $profesionales->links() }}
                </div>
            @else
                <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-12 text-center">
                    <div class="bg-slate-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-slate-900 mb-2">No hay profesionales disponibles</h3>
                    <p class="text-slate-600">Vuelve pronto para ver nuevos profesionales registrados.</p>
                </div>
            @endif
        </section>

    </div>
</div>

</x-app-layout>