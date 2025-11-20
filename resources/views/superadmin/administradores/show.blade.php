<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-bold text-2xl text-slate-800 leading-tight">
                {{ __('Detalle del Administrador') }}
            </h2>
            <div class="space-x-2">
                <a href="{{ route('superadmin.administradores.edit', $administrador) }}" 
                   class="px-4 py-2 bg-orange-600 hover:bg-orange-700 text-white font-semibold rounded-lg shadow-md transition">
                    Editar
                </a>
                <a href="{{ route('superadmin.administradores.index') }}" 
                   class="px-4 py-2 bg-slate-600 hover:bg-slate-700 text-white font-semibold rounded-lg shadow-md transition">
                    Volver
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="mb-4 p-4 bg-green-50 border border-green-200 rounded-lg">
                    <p class="text-sm text-green-600">{{ session('success') }}</p>
                </div>
            @endif

            <!-- Información Personal -->
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 sm:p-8 mb-6">
                <div class="flex items-center space-x-6 mb-6">
                    <!-- Avatar -->
                    <div class="flex-shrink-0">
                        <div class="w-24 h-24 rounded-full bg-gradient-to-br from-orange-400 to-orange-600 flex items-center justify-center text-white text-3xl font-bold shadow-lg">
                            {{ substr($administrador->nombre, 0, 1) }}
                        </div>
                    </div>

                    <!-- Datos básicos -->
                    <div>
                        <h3 class="text-2xl font-bold text-slate-900">
                            {{ $administrador->nombre_completo }}
                        </h3>
                        <p class="text-slate-600">{{ $administrador->email }}</p>
                        <div class="mt-2">
                            @if($administrador->activo)
                                <span class="px-3 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">Activo</span>
                            @else
                                <span class="px-3 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">Inactivo</span>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="border-t border-slate-200 pt-6">
                    <h4 class="text-lg font-semibold text-slate-800 mb-4 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        Información Personal
                    </h4>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <p class="text-sm text-slate-600">Nombre</p>
                            <p class="text-base font-semibold text-slate-900">{{ $administrador->nombre }}</p>
                        </div>

                        <div>
                            <p class="text-sm text-slate-600">Apellido Paterno</p>
                            <p class="text-base font-semibold text-slate-900">{{ $administrador->apellido_paterno }}</p>
                        </div>

                        @if($administrador->apellido_materno)
                            <div>
                                <p class="text-sm text-slate-600">Apellido Materno</p>
                                <p class="text-base font-semibold text-slate-900">{{ $administrador->apellido_materno }}</p>
                            </div>
                        @endif

                        <div>
                            <p class="text-sm text-slate-600">Correo Electrónico</p>
                            <p class="text-base font-semibold text-slate-900">{{ $administrador->email }}</p>
                        </div>

                        <div>
                            <p class="text-sm text-slate-600">Teléfono</p>
                            <p class="text-base font-semibold text-slate-900">{{ $administrador->telefono }}</p>
                        </div>

                        <div>
                            <p class="text-sm text-slate-600">Carnet de Identidad</p>
                            <p class="text-base font-semibold text-slate-900">{{ $administrador->carnet_identidad }}</p>
                        </div>

                        <div>
                            <p class="text-sm text-slate-600">Fecha de Nacimiento</p>
                            <p class="text-base font-semibold text-slate-900">
                                {{ \Carbon\Carbon::parse($administrador->fecha_nacimiento)->format('d/m/Y') }}
                            </p>
                        </div>

                        <div>
                            <p class="text-sm text-slate-600">Género</p>
                            <p class="text-base font-semibold text-slate-900">{{ ucfirst($administrador->genero) }}</p>
                        </div>

                        <div>
                            <p class="text-sm text-slate-600">Ciudad</p>
                            <p class="text-base font-semibold text-slate-900">{{ $administrador->ciudad }}</p>
                        </div>

                        <div class="md:col-span-2">
                            <p class="text-sm text-slate-600">Dirección</p>
                            <p class="text-base font-semibold text-slate-900">{{ $administrador->direccion }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Información de Cuenta -->
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 sm:p-8">
                <h4 class="text-lg font-semibold text-slate-800 mb-4 flex items-center">
                    <svg class="w-5 h-5 mr-2 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                    Información de la Cuenta
                </h4>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <p class="text-sm text-slate-600">Rol</p>
                        <p class="text-base font-semibold text-orange-600">Administrador</p>
                    </div>

                    <div>
                        <p class="text-sm text-slate-600">Fecha de Registro</p>
                        <p class="text-base font-semibold text-slate-900">
                            {{ $administrador->created_at->format('d/m/Y H:i') }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-slate-600">Última Actualización</p>
                        <p class="text-base font-semibold text-slate-900">
                            {{ $administrador->updated_at->format('d/m/Y H:i') }}
                        </p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
