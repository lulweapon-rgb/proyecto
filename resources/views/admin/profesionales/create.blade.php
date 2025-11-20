<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-slate-800 leading-tight">Crear Nuevo Profesional</h2>
    </x-slot>

    <div class="py-6 max-w-4xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-8">
            <form action="{{ route('admin.profesionales.store') }}" method="POST">
                @csrf

                <div class="mb-6">
            <label class="block text-sm font-medium text-slate-700 mb-3">
                Tipo de Cuenta <span class="text-red-500">*</span>
            </label>
            <div class="grid grid-cols-2 gap-3">
                <label class="relative flex items-center p-4 border-2 rounded-lg cursor-pointer transition-all"
                       :class="tipoCliente === 'personal' ? 'border-blue-600 bg-blue-50' : 'border-slate-200 hover:border-slate-300'">
                    <input type="radio" name="tipo_cliente" value="personal" 
                           x-model="tipoCliente"
                           class="w-4 h-4 text-blue-600 focus:ring-blue-500" 
                           required>
                    <div class="ml-3">
                        <span class="block text-sm font-semibold text-slate-900">Personal</span>
                        <span class="block text-xs text-slate-600">Uso individual</span>
                    </div>
                </label>

                <label class="relative flex items-center p-4 border-2 rounded-lg cursor-pointer transition-all"
                       :class="tipoCliente === 'empresa' ? 'border-blue-600 bg-blue-50' : 'border-slate-200 hover:border-slate-300'">
                    <input type="radio" name="tipo_cliente" value="empresa" 
                           x-model="tipoCliente"
                           class="w-4 h-4 text-blue-600 focus:ring-blue-500">
                    <div class="ml-3">
                        <span class="block text-sm font-semibold text-slate-900">Empresa</span>
                        <span class="block text-xs text-slate-600">Uso corporativo</span>
                    </div>
                </label>
            </div>
            <x-input-error :messages="$errors->get('tipo_cliente')" class="mt-2" />
        </div>

        <!-- Datos Personales -->
        <div class="mb-4">
            <h3 class="text-sm font-semibold text-slate-700 mb-3 flex items-center">
                <svg class="w-4 h-4 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
                Datos Personales
            </h3>
        </div>

        <!-- Nombre -->
        <div class="mb-4">
            <x-input-label for="nombre" :value="__('Nombre')" />
            <x-text-input id="nombre" class="block mt-1 w-full" type="text" name="nombre" :value="old('nombre')" required autofocus autocomplete="given-name" placeholder="Ej: Juan" />
            <x-input-error :messages="$errors->get('nombre')" class="mt-2" />
        </div>

        <!-- Apellidos -->
        <div class="grid grid-cols-2 gap-4 mb-4">
            <div>
                <x-input-label for="apellido_paterno" :value="__('Apellido Paterno')" />
                <x-text-input id="apellido_paterno" class="block mt-1 w-full" type="text" name="apellido_paterno" :value="old('apellido_paterno')" required autocomplete="family-name" placeholder="Ej: Pérez" />
                <x-input-error :messages="$errors->get('apellido_paterno')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="apellido_materno" :value="__('Apellido Materno')" />
                <x-text-input id="apellido_materno" class="block mt-1 w-full" type="text" name="apellido_materno" :value="old('apellido_materno')" autocomplete="family-name" placeholder="Ej: García (Opcional)" />
                <x-input-error :messages="$errors->get('apellido_materno')" class="mt-2" />
            </div>
        </div>
                    <!-- Email y Teléfono -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
            <div>
                <x-input-label for="email" :value="__('Correo Electrónico')" />
                <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autocomplete="email" placeholder="ejemplo@correo.com" />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="telefono" :value="__('Teléfono')" />
                <x-text-input id="telefono" class="block mt-1 w-full" type="tel" name="telefono" :value="old('telefono')" required autocomplete="tel" placeholder="70000000" />
                <x-input-error :messages="$errors->get('telefono')" class="mt-2" />
            </div>
        </div>

        <!-- CI y Fecha de Nacimiento -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
            <div>
                <x-input-label for="carnet_identidad" :value="__('Carnet de Identidad')" />
                <x-text-input id="carnet_identidad" class="block mt-1 w-full" type="text" name="carnet_identidad" :value="old('carnet_identidad')" required placeholder="0000000 LP" />
                <x-input-error :messages="$errors->get('carnet_identidad')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="fecha_nacimiento" :value="__('Fecha de Nacimiento')" />
                <x-text-input id="fecha_nacimiento" class="block mt-1 w-full" type="date" name="fecha_nacimiento" :value="old('fecha_nacimiento')" required />
                <x-input-error :messages="$errors->get('fecha_nacimiento')" class="mt-2" />
            </div>
        </div>

        <!-- Género -->
        <div class="mb-4">
            <x-input-label for="genero" :value="__('Género')" />
            <select id="genero" name="genero" class="block mt-1 w-full border-slate-300 focus:border-blue-500 focus:ring-blue-500 rounded-lg shadow-sm" required>
                <option value="">Seleccione...</option>
                <option value="masculino" {{ old('genero') === 'masculino' ? 'selected' : '' }}>Masculino</option>
                <option value="femenino" {{ old('genero') === 'femenino' ? 'selected' : '' }}>Femenino</option>
                <option value="otro" {{ old('genero') === 'otro' ? 'selected' : '' }}>Otro</option>
            </select>
            <x-input-error :messages="$errors->get('genero')" class="mt-2" />
        </div>

        <!-- Dirección y Ciudad -->
        <div class="mb-4">
            <x-input-label for="direccion" :value="__('Dirección')" />
            <x-text-input id="direccion" class="block mt-1 w-full" type="text" name="direccion" :value="old('direccion')" required autocomplete="street-address" placeholder="Calle, número, zona" />
            <x-input-error :messages="$errors->get('direccion')" class="mt-2" />
        </div>

        <div class="mb-4">
            <x-input-label for="ciudad" :value="__('Ciudad')" />
            <select id="ciudad" name="ciudad" class="block mt-1 w-full border-slate-300 focus:border-blue-500 focus:ring-blue-500 rounded-lg shadow-sm" required>
                <option value="">Seleccione...</option>
                <option value="La Paz" {{ old('ciudad', 'La Paz') === 'La Paz' ? 'selected' : '' }}>La Paz</option>
                <option value="Cochabamba" {{ old('ciudad') === 'Cochabamba' ? 'selected' : '' }}>Cochabamba</option>
                <option value="Santa Cruz" {{ old('ciudad') === 'Santa Cruz' ? 'selected' : '' }}>Santa Cruz</option>
                <option value="Oruro" {{ old('ciudad') === 'Oruro' ? 'selected' : '' }}>Oruro</option>
                <option value="Potosí" {{ old('ciudad') === 'Potosí' ? 'selected' : '' }}>Potosí</option>
                <option value="Chuquisaca" {{ old('ciudad') === 'Chuquisaca' ? 'selected' : '' }}>Chuquisaca</option>
                <option value="Tarija" {{ old('ciudad') === 'Tarija' ? 'selected' : '' }}>Tarija</option>
                <option value="Beni" {{ old('ciudad') === 'Beni' ? 'selected' : '' }}>Beni</option>
                <option value="Pando" {{ old('ciudad') === 'Pando' ? 'selected' : '' }}>Pando</option>
            </select>
            <x-input-error :messages="$errors->get('ciudad')" class="mt-2" />
        </div>

        <!-- Datos de Empresa (solo si es empresa) -->
        <div x-show="mostrarEmpresa()" x-transition class="mb-4 p-4 bg-blue-50 rounded-lg border border-blue-200">
            <h3 class="text-sm font-semibold text-slate-700 mb-3 flex items-center">
                <svg class="w-4 h-4 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                </svg>
                Datos de la Empresa
            </h3>

            <div class="mb-4">
                <x-input-label for="razon_social" :value="__('Razón Social')" />
                <x-text-input id="razon_social" class="block mt-1 w-full" type="text" name="razon_social" :value="old('razon_social')" placeholder="Nombre legal de la empresa" />
                <x-input-error :messages="$errors->get('razon_social')" class="mt-2" />
            </div>

            <div class="mb-4">
                <x-input-label for="nit" :value="__('NIT')" />
                <x-text-input id="nit" class="block mt-1 w-full" type="text" name="nit" :value="old('nit')" placeholder="Número de Identificación Tributaria" />
                <x-input-error :messages="$errors->get('nit')" class="mt-2" />
            </div>
        </div>





                <div class="mb-6">
                    <label for="password" class="block text-sm font-medium text-slate-700 mb-2">
                        Contraseña <span class="text-red-500">*</span>
                    </label>
                    <input type="password" id="password" name="password"
                           class="w-full border-slate-300 rounded-lg focus:ring-1 focus:ring-blue-500 focus:border-blue-500 @error('password') border-red-600 @enderror" required autocomplete="new-password">
                    @error('password')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>

                <div class="mb-6">
                    <label for="password_confirmation" class="block text-sm font-medium text-slate-700 mb-2">
                        Confirmar Contraseña <span class="text-red-500">*</span>
                    </label>
                    <input type="password" id="password_confirmation" name="password_confirmation"
                           class="w-full border-slate-300 rounded-lg focus:ring-1 focus:ring-blue-500 focus:border-blue-500" required autocomplete="new-password">
                </div>

                <!-- Campos Profesionales -->
                <div class="mb-6">
                    <label for="nivel_educativo" class="block text-sm font-medium text-slate-700 mb-2">Nivel Educativo</label>
                    <select id="nivel_educativo" name="nivel_educativo" 
                            class="w-full border-slate-300 rounded-lg focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Seleccione</option>
                        <option value="primaria" {{ old('nivel_educativo') == 'primaria' ? 'selected' : '' }}>Primaria</option>
                        <option value="secundaria" {{ old('nivel_educativo') == 'secundaria' ? 'selected' : '' }}>Secundaria</option>
                        <option value="tecnico" {{ old('nivel_educativo') == 'tecnico' ? 'selected' : '' }}>Técnico</option>
                        <option value="universitario" {{ old('nivel_educativo') == 'universitario' ? 'selected' : '' }}>Universitario</option>
                        <option value="posgrado" {{ old('nivel_educativo') == 'posgrado' ? 'selected' : '' }}>Posgrado</option>
                    </select>
                    @error('nivel_educativo')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>

                <div class="mb-6">
                    <label for="titulo_profesional" class="block text-sm font-medium text-slate-700 mb-2">Título Profesional</label>
                    <input type="text" id="titulo_profesional" name="titulo_profesional" value="{{ old('titulo_profesional') }}"
                           class="w-full border-slate-300 rounded-lg focus:ring-1 focus:ring-blue-500 focus:border-blue-500 @error('titulo_profesional') border-red-600 @enderror">
                    @error('titulo_profesional')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>

                <!-- Aquí añade más campos según necesites -->

                <div class="flex justify-end space-x-3 pt-6 border-t">
                    <a href="{{ route('admin.profesionales.index') }}"
                       class="px-6 py-3 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold rounded-lg transition">Cancelar</a>
                    <button type="submit"
                            class="px-8 py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg shadow-md hover:shadow-lg transition">
                        Crear Profesional
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
