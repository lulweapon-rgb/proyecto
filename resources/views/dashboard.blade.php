<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-bold text-2xl text-slate-800 leading-tight">
                    {{ __('Dashboard') }}
                </h2>
                <p class="text-sm text-slate-500 mt-1">
                    Rol: <span class="font-semibold text-blue-600">{{ ucfirst(auth()->user()->getPrimaryRole()->nombre) }}</span>
                </p>
            </div>
            <div class="hidden md:flex items-center space-x-3">
                <!-- Fecha y hora actual -->
                <div class="text-right">
                    <p class="text-sm font-medium text-slate-700">{{ \Carbon\Carbon::now()->locale('es')->isoFormat('dddd') }}</p>
                    <p class="text-xs text-slate-500">{{ \Carbon\Carbon::now()->locale('es')->isoFormat('D [de] MMMM, YYYY') }}</p>
                </div>
                <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-blue-600 rounded-lg flex items-center justify-center text-white shadow-lg">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
            </div>
        </div>
    </x-slot>

    <!-- Welcome Banner -->
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Banner de Bienvenida con gradiente -->
            @php
                $primaryRole = auth()->user()->getPrimaryRole();
                $bannerColors = [
                    'superadmin' => 'from-red-600 via-red-700 to-red-800',
                    'administrador' => 'from-orange-600 via-orange-700 to-orange-800',
                    'gerente' => 'from-yellow-600 via-yellow-700 to-yellow-800',
                    'soporte' => 'from-purple-600 via-purple-700 to-purple-800',
                    'profesional' => 'from-green-600 via-green-700 to-green-800',
                    'cliente' => 'from-blue-600 via-blue-700 to-indigo-700',
                ];
                $bannerColor = $bannerColors[$primaryRole->nombre ?? 'cliente'] ?? 'from-gray-600 via-gray-700 to-gray-800';
            @endphp

            <div class="bg-gradient-to-r {{ $bannerColor }} rounded-2xl shadow-xl overflow-hidden mb-8">
                <div class="px-8 py-10 sm:px-10 sm:py-12">
                    <div class="flex items-center justify-between flex-wrap gap-6">
                        <div class="flex-1 min-w-0">
                            <h3 class="text-3xl font-bold text-white mb-2">
                                👋 ¡Bienvenido, {{ auth()->user()->nombre }}!
                            </h3>
                            <p class="text-white/80 text-lg">
                                Estás conectado como 
                                <span class="font-semibold text-white px-3 py-1 bg-white/20 rounded-full">
                                    {{ ucfirst($primaryRole->nombre) }}
                                </span>
                            </p>
                        </div>
                        
                        <!-- Ilustración -->
                        <div class="flex items-center space-x-4">
                            <div class="hidden lg:flex items-center justify-center w-32 h-32 bg-white/10 backdrop-blur-sm rounded-2xl">
                                <svg class="w-20 h-20 text-white/80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Dashboard específico por rol -->
            @if(auth()->user()->isSuperAdmin())
                @include('dashboard.superadmin')
            @elseif(auth()->user()->isAdmin())
                @include('dashboard.admin')
            @elseif(auth()->user()->isGerente())
                @include('dashboard.gerente')
            @elseif(auth()->user()->isSoporte())
                @include('dashboard.soporte')
            @elseif(auth()->user()->isProfesional())
                @include('dashboard.profesional')
            @else
                @include('dashboard.cliente')
            @endif

        </div>
    </div>
</x-app-layout>
