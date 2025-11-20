<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-slate-800 leading-tight">Crear Nuevo Cliente</h2>
    </x-slot>

    <div class="py-6 max-w-3xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-8">
            <form action="{{ route('admin.clientes.store') }}" method="POST">
                @csrf

                <div class="mb-6">
                    <label for="nombre" class="block text-sm font-medium text-slate-700 mb-2">Nombre <span class="text-red-500">*</span></label>
                    <input type="text" id="nombre" name="nombre" 
                           value="{{ old('nombre') }}"
                           class="w-full border-slate-300 rounded-lg focus:ring-1 focus:ring-blue-500 focus:border-blue-500 @error('nombre') border-red-600 @enderror" required>
                    @error('nombre')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Agrega aquí apellido_paterno, apellido_materno, email, telefono, password -->

                <div class="mb-6">
                    <label for="apellido_paterno" class="block text-sm font-medium text-slate-700 mb-2">Apellido Paterno <span class="text-red-500">*</span></label>
                    <input type="text" id="apellido_paterno" name="apellido_paterno" 
                           value="{{ old('apellido_paterno') }}"
                           class="w-full border-slate-300 rounded-lg focus:ring-1 focus:ring-blue-500 focus:border-blue-500 @error('apellido_paterno') border-red-600 @enderror" required>
                    @error('apellido_paterno')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-6">
                    <label for="apellido_materno" class="block text-sm font-medium text-slate-700 mb-2">Apellido Materno</label>
                    <input type="text" id="apellido_materno" name="apellido_materno" 
                           value="{{ old('apellido_materno') }}"
                           class="w-full border-slate-300 rounded-lg focus:ring-1 focus:ring-blue-500 focus:border-blue-500 @error('apellido_materno') border-red-600 @enderror">
                    @error('apellido_materno')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-6">
                    <label for="email" class="block text-sm font-medium text-slate-700 mb-2">Correo Electrónico <span class="text-red-500">*</span></label>
                    <input type="email" id="email" name="email" 
                           value="{{ old('email') }}"
                           class="w-full border-slate-300 rounded-lg focus:ring-1 focus:ring-blue-500 focus:border-blue-500 @error('email') border-red-600 @enderror" required>
                    @error('email')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-6">
                    <label for="telefono" class="block text-sm font-medium text-slate-700 mb-2">Teléfono</label>
                    <input type="text" id="telefono" name="telefono" 
                           value="{{ old('telefono') }}"
                           class="w-full border-slate-300 rounded-lg focus:ring-1 focus:ring-blue-500 focus:border-blue-500 @error('telefono') border-red-600 @enderror">
                    @error('telefono')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-6">
                    <label for="password" class="block text-sm font-medium text-slate-700 mb-2">Contraseña <span class="text-red-500">*</span></label>
                    <input type="password" id="password" name="password"
                           class="w-full border-slate-300 rounded-lg focus:ring-1 focus:ring-blue-500 focus:border-blue-500 @error('password') border-red-600 @enderror" required>
                    @error('password')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                
                <div class="mb-6">
                    <label for="password_confirmation" class="block text-sm font-medium text-slate-700 mb-2">Confirmar Contraseña <span class="text-red-500">*</span></label>
                    <input type="password" id="password_confirmation" name="password_confirmation"
                           class="w-full border-slate-300 rounded-lg focus:ring-1 focus:ring-blue-500 focus:border-blue-500" required>
                </div>

                <div class="flex justify-end space-x-3 pt-6 border-t">
                    <a href="{{ route('admin.clientes.index') }}"
                       class="px-6 py-3 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold rounded-lg transition">Cancelar</a>
                    <button type="submit"
                            class="px-8 py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg shadow-md hover:shadow-lg transition">
                        Crear Cliente
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
