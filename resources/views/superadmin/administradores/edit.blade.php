<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-slate-800 leading-tight">
            {{ __('Editar Administrador') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 sm:p-8">
                
                <form method="POST" action="{{ route('superadmin.administradores.update', $administrador) }}">
                    @csrf
                    @method('PUT')

                    <!-- Datos Personales -->
                    <div class="mb-6">
                        <h3 class="text-lg font-semibold text-slate-800 mb-4 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                            Datos Personales
                        </h3>
                    </div>

                    <!-- Nombre -->
                    <div class="mb-4">
                        <x-input-label for="nombre" :value="__('Nombre')" />
                        <x-text-input id="nombre" class="block mt-1 w-full" type="text" name="nombre" :value="old('nombre', $administrador->nombre)" required placeholder="Ej: Juan" />
                        <x-input-error :messages="$errors->get('nombre')" class="mt-2" />
                    </div>

                    <!-- Apellidos -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <x-input-label for="apellido_paterno" :value="__('Apellido Paterno')" />
                            <x-text-input id="apellido_paterno" class="block mt-1 w-full" type="text" name="apellido_paterno" :value="old('apellido_paterno', $administrador->apellido_paterno)" required placeholder="Ej: Pérez" />
                            <x-input-error :messages="$errors->get('apellido_paterno')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="apellido_materno" :value="__('Apellido Materno')" />
                            <x-text-input id="apellido_materno" class="block mt-1 w-full" type="text" name="apellido_materno" :value="old('apellido_materno', $administrador->apellido_materno)" placeholder="Ej: García (Opcional)" />
                            <x-input-error :messages="$errors->get('apellido_materno')" class="mt-2" />
                        </div>
                    </div>

                    <!-- Email y Teléfono -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <x-input-label for="email" :value="__('Correo Electrónico')" />
                            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email', $administrador->email)" required placeholder="ejemplo@correo.com" />
                            <x-input-error :messages="$errors->get('email')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="telefono" :value="__('Teléfono')" />
                            <x-text-input id="telefono" class="block mt-1 w-full" type="tel" name="telefono" :value="old('telefono', $administrador->telefono)" required placeholder="70000000" />
                            <x-input-error :messages="$errors->get('telefono')" class="mt-2" />
                        </div>
                    </div>

                    <!-- CI y Fecha de Nacimiento -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <x-input-label for="carnet_identidad" :value="__('Carnet de Identidad')" />
                            <x-text-input id="carnet_identidad" class="block mt-1 w-full" type="text" name="carnet_identidad" :value="old('carnet_identidad', $administrador->carnet_identidad)" required placeholder="0000000 LP" />
                            <x-input-error :messages="$errors->get('carnet_identidad')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="fecha_nacimiento" :value="__('Fecha de Nacimiento')" />
                            <x-text-input id="fecha_nacimiento" class="block mt-1 w-full" type="date" name="fecha_nacimiento" :value="old('fecha_nacimiento', $administrador->fecha_nacimiento)" required />
                            <x-input-error :messages="$errors->get('fecha_nacimiento')" class="mt-2" />
                        </div>
                    </div>

                    <!-- Género -->
                    <div class="mb-4">
                        <x-input-label for="genero" :value="__('Género')" />
                        <select id="genero" name="genero" class="block mt-1 w-full border-slate-300 focus:border-orange-500 focus:ring-orange-500 rounded-lg shadow-sm" required>
                            <option value="">Seleccione...</option>
                            <option value="masculino" {{ old('genero', $administrador->genero) === 'masculino' ? 'selected' : '' }}>Masculino</option>
                            <option value="femenino" {{ old('genero', $administrador->genero) === 'femenino' ? 'selected' : '' }}>Femenino</option>
                            <option value="otro" {{ old('genero', $administrador->genero) === 'otro' ? 'selected' : '' }}>Otro</option>
                        </select>
                        <x-input-error :messages="$errors->get('genero')" class="mt-2" />
                    </div>

                    <!-- Dirección -->
                    <div class="mb-4">
                        <x-input-label for="direccion" :value="__('Dirección')" />
                        <x-text-input id="direccion" class="block mt-1 w-full" type="text" name="direccion" :value="old('direccion', $administrador->direccion)" required placeholder="Calle, número, zona" />
                        <x-input-error :messages="$errors->get('direccion')" class="mt-2" />
                    </div>

                    <!-- Ciudad -->
                    <div class="mb-6">
                        <x-input-label for="ciudad" :value="__('Ciudad')" />
                        <select id="ciudad" name="ciudad" class="block mt-1 w-full border-slate-300 focus:border-orange-500 focus:ring-orange-500 rounded-lg shadow-sm" required>
                            <option value="">Seleccione...</option>
                            <option value="La Paz" {{ old('ciudad', $administrador->ciudad) === 'La Paz' ? 'selected' : '' }}>La Paz</option>
                            <option value="Cochabamba" {{ old('ciudad', $administrador->ciudad) === 'Cochabamba' ? 'selected' : '' }}>Cochabamba</option>
                            <option value="Santa Cruz" {{ old('ciudad', $administrador->ciudad) === 'Santa Cruz' ? 'selected' : '' }}>Santa Cruz</option>
                            <option value="Oruro" {{ old('ciudad', $administrador->ciudad) === 'Oruro' ? 'selected' : '' }}>Oruro</option>
                            <option value="Potosí" {{ old('ciudad', $administrador->ciudad) === 'Potosí' ? 'selected' : '' }}>Potosí</option>
                            <option value="Chuquisaca" {{ old('ciudad', $administrador->ciudad) === 'Chuquisaca' ? 'selected' : '' }}>Chuquisaca</option>
                            <option value="Tarija" {{ old('ciudad', $administrador->ciudad) === 'Tarija' ? 'selected' : '' }}>Tarija</option>
                            <option value="Beni" {{ old('ciudad', $administrador->ciudad) === 'Beni' ? 'selected' : '' }}>Beni</option>
                            <option value="Pando" {{ old('ciudad', $administrador->ciudad) === 'Pando' ? 'selected' : '' }}>Pando</option>
                        </select>
                        <x-input-error :messages="$errors->get('ciudad')" class="mt-2" />
                    </div>

                    <!-- Estado -->
                    <div class="mb-6 border-t border-slate-200 pt-6">
                        <h3 class="text-lg font-semibold text-slate-800 mb-4 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                            </svg>
                            Estado de la Cuenta
                        </h3>
                    </div>

                    <div class="mb-6">
                        <label class="flex items-center">
                            <input type="checkbox" name="activo" value="1" {{ old('activo', $administrador->activo) ? 'checked' : '' }} 
                                   class="rounded border-slate-300 text-orange-600 focus:ring-orange-500">
                            <span class="ml-2 text-sm text-slate-700">Cuenta Activa</span>
                        </label>
                        <p class="text-xs text-slate-500 mt-1">Si desmarcas esta opción, el administrador no podrá iniciar sesión.</p>
                    </div>

                    <!-- Botones -->
                    <div class="flex justify-end space-x-3">
                        <a href="{{ route('superadmin.administradores.show', $administrador) }}" 
                           class="px-6 py-3 bg-slate-200 hover:bg-slate-300 text-slate-700 font-semibold rounded-lg transition">
                            Cancelar
                        </a>
                        <x-primary-button class="px-6 py-3 bg-orange-600 hover:bg-orange-700">
                            Guardar Cambios
                        </x-primary-button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</x-app-layout>
