<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-slate-800 leading-tight">
            {{ __('Mi Perfil') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            
            <!-- Actualizar Información de Perfil -->
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 sm:p-8">
                <div class="mb-6">
                    <h3 class="text-lg font-semibold text-slate-800 mb-2 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        {{ __('Información del Perfil') }}
                    </h3>
                    <p class="text-sm text-slate-600">
                        Actualiza la información personal de tu cuenta.
                    </p>
                </div>

                <form method="POST" action="{{ route('profile.update') }}">
                    @csrf
                    @method('PATCH')

                    <!-- Nombre -->
                    <div class="mb-4">
                        <x-input-label for="nombre" :value="__('Nombre')" />
                        <x-text-input id="nombre" class="block mt-1 w-full" type="text" name="nombre" :value="old('nombre', auth()->user()->nombre)" required autofocus placeholder="Ej: Juan" />
                        <x-input-error :messages="$errors->get('nombre')" class="mt-2" />
                    </div>

                    <!-- Apellidos -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <x-input-label for="apellido_paterno" :value="__('Apellido Paterno')" />
                            <x-text-input id="apellido_paterno" class="block mt-1 w-full" type="text" name="apellido_paterno" :value="old('apellido_paterno', auth()->user()->apellido_paterno)" required placeholder="Ej: Pérez" />
                            <x-input-error :messages="$errors->get('apellido_paterno')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="apellido_materno" :value="__('Apellido Materno')" />
                            <x-text-input id="apellido_materno" class="block mt-1 w-full" type="text" name="apellido_materno" :value="old('apellido_materno', auth()->user()->apellido_materno)" placeholder="Ej: García (Opcional)" />
                            <x-input-error :messages="$errors->get('apellido_materno')" class="mt-2" />
                        </div>
                    </div>

                    <!-- Email y Teléfono -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <x-input-label for="email" :value="__('Correo Electrónico')" />
                            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email', auth()->user()->email)" required placeholder="ejemplo@correo.com" />
                            <x-input-error :messages="$errors->get('email')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="telefono" :value="__('Teléfono')" />
                            <x-text-input id="telefono" class="block mt-1 w-full" type="tel" name="telefono" :value="old('telefono', auth()->user()->telefono)" placeholder="70000000" />
                            <x-input-error :messages="$errors->get('telefono')" class="mt-2" />
                        </div>
                    </div>

                    <!-- CI y Fecha de Nacimiento -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <x-input-label for="carnet_identidad" :value="__('Carnet de Identidad')" />
                            <x-text-input id="carnet_identidad" class="block mt-1 w-full" type="text" name="carnet_identidad" :value="old('carnet_identidad', auth()->user()->carnet_identidad)" placeholder="0000000 LP" />
                            <x-input-error :messages="$errors->get('carnet_identidad')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="fecha_nacimiento" :value="__('Fecha de Nacimiento')" />
                            <x-text-input id="fecha_nacimiento" class="block mt-1 w-full" type="date" name="fecha_nacimiento" :value="old('fecha_nacimiento', auth()->user()->fecha_nacimiento)" />
                            <x-input-error :messages="$errors->get('fecha_nacimiento')" class="mt-2" />
                        </div>
                    </div>

                    <!-- Género -->
                    <div class="mb-4">
                        <x-input-label for="genero" :value="__('Género')" />
                        <select id="genero" name="genero" class="block mt-1 w-full border-slate-300 focus:border-blue-500 focus:ring-blue-500 rounded-lg shadow-sm">
                            <option value="">Seleccione...</option>
                            <option value="masculino" {{ old('genero', auth()->user()->genero) === 'masculino' ? 'selected' : '' }}>Masculino</option>
                            <option value="femenino" {{ old('genero', auth()->user()->genero) === 'femenino' ? 'selected' : '' }}>Femenino</option>
                            <option value="otro" {{ old('genero', auth()->user()->genero) === 'otro' ? 'selected' : '' }}>Otro</option>
                        </select>
                        <x-input-error :messages="$errors->get('genero')" class="mt-2" />
                    </div>

                    <!-- Dirección -->
                    <div class="mb-4">
                        <x-input-label for="direccion" :value="__('Dirección')" />
                        <x-text-input id="direccion" class="block mt-1 w-full" type="text" name="direccion" :value="old('direccion', auth()->user()->direccion)" placeholder="Calle, número, zona" />
                        <x-input-error :messages="$errors->get('direccion')" class="mt-2" />
                    </div>

                    <!-- Ciudad -->
                    <div class="mb-6">
                        <x-input-label for="ciudad" :value="__('Ciudad')" />
                        <select id="ciudad" name="ciudad" class="block mt-1 w-full border-slate-300 focus:border-blue-500 focus:ring-blue-500 rounded-lg shadow-sm">
                            <option value="">Seleccione...</option>
                            <option value="La Paz" {{ old('ciudad', auth()->user()->ciudad) === 'La Paz' ? 'selected' : '' }}>La Paz</option>
                            <option value="Cochabamba" {{ old('ciudad', auth()->user()->ciudad) === 'Cochabamba' ? 'selected' : '' }}>Cochabamba</option>
                            <option value="Santa Cruz" {{ old('ciudad', auth()->user()->ciudad) === 'Santa Cruz' ? 'selected' : '' }}>Santa Cruz</option>
                            <option value="Oruro" {{ old('ciudad', auth()->user()->ciudad) === 'Oruro' ? 'selected' : '' }}>Oruro</option>
                            <option value="Potosí" {{ old('ciudad', auth()->user()->ciudad) === 'Potosí' ? 'selected' : '' }}>Potosí</option>
                            <option value="Chuquisaca" {{ old('ciudad', auth()->user()->ciudad) === 'Chuquisaca' ? 'selected' : '' }}>Chuquisaca</option>
                            <option value="Tarija" {{ old('ciudad', auth()->user()->ciudad) === 'Tarija' ? 'selected' : '' }}>Tarija</option>
                            <option value="Beni" {{ old('ciudad', auth()->user()->ciudad) === 'Beni' ? 'selected' : '' }}>Beni</option>
                            <option value="Pando" {{ old('ciudad', auth()->user()->ciudad) === 'Pando' ? 'selected' : '' }}>Pando</option>
                        </select>
                        <x-input-error :messages="$errors->get('ciudad')" class="mt-2" />
                    </div>

                    <!-- Mensaje de éxito -->
                    @if (session('status') === 'profile-updated')
                        <div class="mb-4 p-4 bg-green-50 border border-green-200 rounded-lg">
                            <p class="text-sm text-green-600">{{ __('Perfil actualizado correctamente.') }}</p>
                        </div>
                    @endif

                    <div class="flex justify-end">
                        <x-primary-button class="px-6 py-3">
                            {{ __('Guardar Cambios') }}
                        </x-primary-button>
                    </div>
                </form>
            </div>

            <!-- Actualizar Contraseña -->
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 sm:p-8">
                <div class="mb-6">
                    <h3 class="text-lg font-semibold text-slate-800 mb-2 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                        {{ __('Seguridad de la Cuenta') }}
                    </h3>
                    <p class="text-sm text-slate-600">
                        Asegúrate de usar una contraseña segura con al menos 8 caracteres.
                    </p>
                </div>

                <form method="POST" action="{{ route('password.update') }}">
                    @csrf
                    @method('PUT')

                    <!-- Contraseña Actual -->
                    <div class="mb-4">
                        <x-input-label for="current_password" :value="__('Contraseña Actual')" />
                        <x-text-input id="current_password" class="block mt-1 w-full" type="password" name="current_password" required placeholder="Ingresa tu contraseña actual" />
                        <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2" />
                    </div>

                    <!-- Nueva Contraseña -->
                    <div class="mb-4">
                        <x-input-label for="password" :value="__('Nueva Contraseña')" />
                        <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required placeholder="Mínimo 8 caracteres" />
                        <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2" />
                    </div>

                    <!-- Confirmar Nueva Contraseña -->
                    <div class="mb-6">
                        <x-input-label for="password_confirmation" :value="__('Confirmar Nueva Contraseña')" />
                        <x-text-input id="password_confirmation" class="block mt-1 w-full" type="password" name="password_confirmation" required placeholder="Repite tu nueva contraseña" />
                        <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2" />
                    </div>

                    <!-- Mensaje de éxito -->
                    @if (session('status') === 'password-updated')
                        <div class="mb-4 p-4 bg-green-50 border border-green-200 rounded-lg">
                            <p class="text-sm text-green-600">{{ __('Contraseña actualizada correctamente.') }}</p>
                        </div>
                    @endif

                    <div class="flex justify-end">
                        <x-primary-button class="px-6 py-3">
                            {{ __('Actualizar Contraseña') }}
                        </x-primary-button>
                    </div>
                </form>
            </div>

            <!-- Eliminar Cuenta -->
            <div class="bg-white rounded-xl shadow-sm border border-red-200 p-6 sm:p-8">
                <div class="mb-6">
                    <h3 class="text-lg font-semibold text-red-800 mb-2 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                        {{ __('Zona de Peligro') }}
                    </h3>
                    <p class="text-sm text-slate-600 mb-4">
                        Una vez que elimines tu cuenta, todos los recursos y datos se eliminarán permanentemente. Antes de continuar, descarga cualquier información que desees conservar.
                    </p>
                </div>

                <form method="POST" action="{{ route('profile.destroy') }}" x-data="{ confirmDelete: false }">
                    @csrf
                    @method('DELETE')

                    <div class="mb-4">
                        <x-input-label for="password_delete" :value="__('Confirma tu contraseña para continuar')" />
                        <x-text-input id="password_delete" class="block mt-1 w-full" type="password" name="password" placeholder="Ingresa tu contraseña" />
                        <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2" />
                    </div>

                    <div class="flex justify-end">
                        <button type="submit" 
                                class="px-6 py-3 bg-red-600 hover:bg-red-700 text-white font-semibold rounded-lg shadow-md hover:shadow-lg transition"
                                onclick="return confirm('¿Estás seguro de que deseas eliminar tu cuenta? Esta acción no se puede deshacer.')">
                            {{ __('Eliminar Cuenta') }}
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</x-app-layout>
