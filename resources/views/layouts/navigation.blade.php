<!-- Sidebar Navigation para Plataforma de Oficios -->
<div x-data="{ 
    sidebarOpen: true, 
    userMenuOpen: false,
    isMobile: window.innerWidth < 768
}" 
@resize.window="isMobile = window.innerWidth < 768"
class="relative">
    
    <!-- Overlay para móviles cuando el sidebar está abierto -->
    <div 
        x-show="sidebarOpen && isMobile" 
        @click="sidebarOpen = false"
        x-transition:enter="transition-opacity ease-linear duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition-opacity ease-linear duration-300"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 bg-gray-900 bg-opacity-75 z-40 lg:hidden"
    ></div>

    <!-- Sidebar -->
    <aside 
        :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
        class="fixed top-0 left-0 z-50 h-screen transition-transform duration-300 ease-in-out bg-gradient-to-b from-slate-800 via-slate-900 to-slate-950 lg:translate-x-0"
        :style="sidebarOpen && !isMobile ? 'width: 280px' : 'width: 80px'"
    >
        <div class="flex flex-col h-full">
            
            <!-- Header del Sidebar con Logo -->
            <div class="flex items-center justify-between px-4 py-6 border-b border-slate-700">
                <a href="{{ route('welcome') }}" class="flex items-center space-x-3 group">
                    <!-- Icono de Herramientas -->
                    <div class="flex-shrink-0 w-10 h-10 bg-gradient-to-br from-blue-500 to-blue-600 rounded-lg flex items-center justify-center shadow-lg group-hover:shadow-blue-500/50 transition-shadow">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    
                    <!-- Nombre de la App -->
                    <div x-show="sidebarOpen && !isMobile" x-transition class="overflow-hidden">
                        <h1 class="text-white font-bold text-lg leading-tight">Oficios</h1>
                        <p class="text-blue-400 text-xs">La Paz, Bolivia</p>
                    </div>
                </a>

                <!-- Botón para cerrar/abrir sidebar (solo desktop) -->
                <button 
                    @click="sidebarOpen = !sidebarOpen"
                    class="hidden lg:flex items-center justify-center w-8 h-8 rounded-lg bg-slate-700 text-slate-300 hover:bg-slate-600 hover:text-white transition-all"
                >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 19l-7-7 7-7m8 14l-7-7 7-7"/>
                    </svg>
                </button>
            </div>

            <!-- Perfil del Usuario -->
            <div class="px-4 py-4 border-b border-slate-700">
                <div class="relative" x-data="{ open: false }">
                    <button 
                        @click="open = !open"
                        class="flex items-center w-full space-x-3 p-2 rounded-lg hover:bg-slate-700/50 transition-all group"
                    >
                        <!-- Avatar -->
                        @php
    // Inicializa $primaryRole de forma segura para usuario anónimo
    $primaryRole = null;
    if (auth()->check()) {
        $primaryRole = auth()->user()->getPrimaryRole();
    }
    $avatarColors = [
        'superadmin' => 'from-red-500 to-red-600',
        'administrador' => 'from-orange-400 to-orange-600',
        'gerente' => 'from-yellow-400 to-yellow-600',
        'soporte' => 'from-purple-400 to-purple-600',
        'profesional' => 'from-green-400 to-green-600',
        'cliente' => 'from-blue-400 to-blue-600',
    ];
    $color = $avatarColors[$primaryRole->nombre ?? 'cliente'] ?? 'from-gray-400 to-gray-600';
@endphp

<div class="flex-shrink-0">
    <div class="w-10 h-10 rounded-full bg-gradient-to-br {{ $color }} flex items-center justify-center text-white font-semibold shadow-lg">
        {{ auth()->check() ? substr(auth()->user()->nombre, 0, 1) : '?' }}
    </div>
</div>

<div x-show="sidebarOpen && !isMobile" x-transition class="flex-1 text-left overflow-hidden">
    <p class="text-white font-medium text-sm truncate">
        {{ auth()->check() ? auth()->user()->nombre_completo : 'Invitado' }}
    </p>
    <p class="text-slate-400 text-xs truncate">
        {{ ucfirst($primaryRole->nombre ?? 'Invitado') }}
    </p>
</div>

                        <!-- Info Usuario -->
                        <div x-show="sidebarOpen && !isMobile" x-transition class="flex-1 text-left overflow-hidden">
                            <p class="text-white font-medium text-sm truncate">
                                {{ Auth::check() ? Auth::user()->nombre_completo : 'Invitado' }}
                            </p>
                            <p class="text-slate-400 text-xs truncate">
                                {{ ucfirst($primaryRole->nombre ?? 'Usuario') }}
                            </p>
                        </div>
                        <!-- Icono Dropdown -->
                        <svg 
                            x-show="sidebarOpen && !isMobile"
                            :class="open ? 'rotate-180' : ''"
                            class="w-4 h-4 text-slate-400 transition-transform" 
                            fill="none" 
                            stroke="currentColor" 
                            viewBox="0 0 24 24"
                        >
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>

                    <!-- Dropdown Menu -->
                    <div 
                        x-show="open" 
                        @click.away="open = false"
                        x-transition:enter="transition ease-out duration-100"
                        x-transition:enter-start="transform opacity-0 scale-95"
                        x-transition:enter-end="transform opacity-100 scale-100"
                        x-transition:leave="transition ease-in duration-75"
                        x-transition:leave-start="transform opacity-100 scale-100"
                        x-transition:leave-end="transform opacity-0 scale-95"
                        class="absolute left-0 right-0 mt-2 bg-slate-800 rounded-lg shadow-xl border border-slate-700 z-50"
                    >
                        <a href="{{ route('profile.edit') }}" class="flex items-center px-4 py-3 text-sm text-slate-300 hover:bg-slate-700 hover:text-white transition-colors rounded-t-lg">
                            <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                            {{ __('Mi Perfil') }}
                        </a>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="flex items-center w-full px-4 py-3 text-sm text-red-400 hover:bg-slate-700 hover:text-red-300 transition-colors rounded-b-lg">
                                <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                </svg>
                                {{ __('Cerrar Sesión') }}
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Enlaces de Navegación -->
            <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto">
                
                <!-- Dashboard -->
                <a 
                    href="{{ route('dashboard') }}" 
                    class="flex items-center px-3 py-3 rounded-lg transition-all group {{ request()->routeIs('dashboard') ? 'bg-blue-600 text-white shadow-lg shadow-blue-500/50' : 'text-slate-300 hover:bg-slate-700/50 hover:text-white' }}"
                >
                    <svg class="w-6 h-6 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                    <span x-show="sidebarOpen && !isMobile" x-transition class="ml-3 font-medium">
                        {{ __('Dashboard') }}
                    </span>
                    @if(request()->routeIs('dashboard'))
                        <span x-show="sidebarOpen && !isMobile" class="ml-auto">
                            <span class="w-2 h-2 bg-white rounded-full animate-pulse"></span>
                        </span>
                    @endif
                </a>

                <!-- MENÚ SUPERADMIN -->
                @if(auth()->check() && auth()->user()->isSuperAdmin())
                    
                    <div class="py-2">
                        <div class="border-t border-slate-700"></div>
                    </div>

                    <div x-show="sidebarOpen && !isMobile" x-transition class="px-3 py-2">
                        <p class="text-xs font-semibold text-red-500 uppercase tracking-wider">
                            {{ __('SuperAdmin') }}
                        </p>
                    </div>

                    <!-- Administradores -->
                    <a 
                        href="{{ route('superadmin.administradores.index') }}" 
                        class="flex items-center px-3 py-3 rounded-lg transition-all group {{ request()->routeIs('superadmin.administradores.*') ? 'bg-red-600 text-white shadow-lg shadow-red-500/50' : 'text-slate-300 hover:bg-slate-700/50 hover:text-white' }}"
                    >
                        <svg class="w-6 h-6 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                        <span x-show="sidebarOpen && !isMobile" x-transition class="ml-3 font-medium">
                            {{ __('Administradores') }}
                        </span>
                    </a>

                    <!-- Gerentes -->
                    <a 
                        href="{{ route('superadmin.gerentes.index') }}" 
                        class="flex items-center px-3 py-3 rounded-lg transition-all group {{ request()->routeIs('superadmin.gerentes.*') ? 'bg-orange-600 text-white shadow-lg shadow-orange-500/50' : 'text-slate-300 hover:bg-slate-700/50 hover:text-white' }}"
                    >
                        <svg class="w-6 h-6 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                        <span x-show="sidebarOpen && !isMobile" x-transition class="ml-3 font-medium">
                            {{ __('Gerentes') }}
                        </span>
                    </a>

                    <!-- Soporte -->
                    <a 
                        href="{{ route('superadmin.soportes.index') }}" 
                        class="flex items-center px-3 py-3 rounded-lg transition-all group {{ request()->routeIs('superadmin.soportes.*') ? 'bg-purple-600 text-white shadow-lg shadow-purple-500/50' : 'text-slate-300 hover:bg-slate-700/50 hover:text-white' }}"
                    >
                        <svg class="w-6 h-6 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"/>
                        </svg>
                        <span x-show="sidebarOpen && !isMobile" x-transition class="ml-3 font-medium">
                            {{ __('Soporte') }}
                        </span>
                    </a>

                @endif

                <!-- MENÚ ADMINISTRADOR -->
                @if(auth()->check() && auth()->user()->isAdmin() || auth()->check() &&  auth()->user()->isSuperAdmin())
                    
                    <div class="py-2">
                        <div class="border-t border-slate-700"></div>
                    </div>

                    <div x-show="sidebarOpen && !isMobile" x-transition class="px-3 py-2">
                        <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">
                            {{ __('Gestión') }}
                        </p>
                    </div>

                    <a 
                        href="{{ route('admin.clientes.index') }}" 
                        class="flex items-center px-3 py-3 rounded-lg transition-all group {{ request()->routeIs('admin.clientes.*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-500/50' : 'text-slate-300 hover:bg-slate-700/50 hover:text-white' }}"
                    >
                        <svg class="w-6 h-6 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                        <span x-show="sidebarOpen && !isMobile" x-transition class="ml-3 font-medium">
                            {{ __('Clientes') }}
                        </span>
                    </a>

                    <a 
                        href="{{ route('admin.profesionales.index') }}" 
                        class="flex items-center px-3 py-3 rounded-lg transition-all group {{ request()->routeIs('admin.profesionales.*') ? 'bg-green-600 text-white shadow-lg shadow-green-500/50' : 'text-slate-300 hover:bg-slate-700/50 hover:text-white' }}"
                    >
                        <svg class="w-6 h-6 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                        <span x-show="sidebarOpen && !isMobile" x-transition class="ml-3 font-medium">
                            {{ __('Profesionales') }}
                        </span>
                    </a>
                    <!-- Ejemplo de item en sidebar -->
                    @php
                        $isActiveSoporte = request()->routeIs('admin.soportes.*');
                    @endphp

                    <a
                        href="{{ route('admin.soportes.index') }}"
                        class="flex items-center px-3 py-3 rounded-lg transition-all group {{ request()->routeIs('admin.soportes.*') ? 'bg-purple-600 text-white shadow-lg shadow-purple-500/50' : 'text-slate-300 hover:bg-slate-700/50 hover:text-white' }}">
                                <svg class="w-6 h-6 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"/>
                                </svg>
                                <span x-show="sidebarOpen && !isMobile" x-transition class="ml-3 font-medium">
                                    {{ __('Soportes') }}
                                </span>
                            </a>

                @endif

                <!-- Divisor -->
                <div class="py-2">
                    <div class="border-t border-slate-700"></div>
                </div>

                <!-- Enlaces Adicionales -->
                <div x-show="sidebarOpen && !isMobile" x-transition class="px-3 py-2">
                    <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">
                        {{ __('Recursos') }}
                    </p>
                </div>

                <!-- Ayuda -->
                <a 
                    href="#" 
                    class="flex items-center px-3 py-3 text-slate-300 rounded-lg hover:bg-slate-700/50 hover:text-white transition-all group"
                >
                    <svg class="w-6 h-6 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span x-show="sidebarOpen && !isMobile" x-transition class="ml-3 font-medium">
                        {{ __('Ayuda') }}
                    </span>
                </a>

            </nav>

            <!-- Footer del Sidebar -->
            <div class="px-4 py-4 border-t border-slate-700">
                <div x-show="sidebarOpen && !isMobile" x-transition class="text-center">
                    <p class="text-xs text-slate-500">
                        © {{ date('Y') }} Oficios Bolivia
                    </p>
                    <p class="text-xs text-slate-600 mt-1">
                        v1.0.0
                    </p>
                </div>
                <div x-show="!sidebarOpen || isMobile" class="flex justify-center">
                    <div class="w-8 h-1 bg-slate-700 rounded-full"></div>
                </div>
            </div>

        </div>
    </aside>

    <!-- Botón flotante para abrir el sidebar en móviles -->
    <button 
        x-show="!sidebarOpen && isMobile"
        @click="sidebarOpen = true"
        class="fixed bottom-6 right-6 z-50 w-14 h-14 bg-gradient-to-br from-blue-600 to-blue-700 text-white rounded-full shadow-2xl flex items-center justify-center lg:hidden hover:scale-110 transition-transform"
    >
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
        </svg>
    </button>

</div>
