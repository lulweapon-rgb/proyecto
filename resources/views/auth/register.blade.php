<x-guest-layout>
    <div class="mb-6 text-center">
        <h2 class="text-2xl font-bold text-slate-800">Crear Cuenta</h2>
        <p class="text-sm text-slate-600 mt-1">Únete a Oficios Bolivia</p>
    </div>

    <form method="POST" action="{{ route('register') }}" x-data="{ 
        tipoCliente: 'personal',
        mostrarEmpresa() {
            return this.tipoCliente === 'empresa';
        }
    }">
        @csrf

        <!-- Tipo de Cliente -->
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

        <!-- Contraseña -->
        <div class="mb-4">
            <h3 class="text-sm font-semibold text-slate-700 mb-3 flex items-center">
                <svg class="w-4 h-4 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                </svg>
                Seguridad
            </h3>
        </div>

        <div class="mb-4">
            <x-input-label for="password" :value="__('Contraseña')" />
            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="new-password" 
                            placeholder="Mínimo 8 caracteres" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="mb-6">
            <x-input-label for="password_confirmation" :value="__('Confirmar Contraseña')" />
            <x-text-input id="password_confirmation" class="block mt-1 w-full"
                            type="password"
                            name="password_confirmation" required autocomplete="new-password" 
                            placeholder="Repite tu contraseña" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <!-- Términos y Condiciones -->
        <!--<div class="mb-6">
            <label class="flex items-start">
                <input type="checkbox" class="mt-1 rounded border-slate-300 text-blue-600 focus:ring-blue-500" required>
                <span class="ml-2 text-xs text-slate-600">
                    Acepto los <a href="#" class="text-blue-600 hover:text-blue-700 font-semibold">términos y condiciones</a> y la <a href="#" class="text-blue-600 hover:text-blue-700 font-semibold">política de privacidad</a> de Oficios Bolivia
                </span>
            </label>
        </div>-->

        <!-- Errores Generales -->
        @if($errors->has('error'))
            <div class="mb-4 p-4 bg-red-50 border border-red-200 rounded-lg">
                <p class="text-sm text-red-600">{{ $errors->first('error') }}</p>
            </div>
        @endif

        <!-- Botones -->
        <div class="flex items-center justify-between mt-6">
            <a class="text-sm text-slate-600 hover:text-slate-900 font-medium" href="{{ route('login') }}">
                ¿Ya tienes cuenta?
            </a>

            <x-primary-button class="px-6 py-3">
                {{ __('Registrarse') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
