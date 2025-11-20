<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-slate-800 leading-tight">Editar Cliente</h2>
    </x-slot>

    <div class="py-6 max-w-3xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-8">
            <form action="{{ route('admin.clientes.update', $cliente) }}" method="POST">
                @csrf
                @method('PUT')

                <!-- Usa los mismos campos del create.blade.php pero con value="{{ old('campo', $cliente->campo) }}" -->
                
                <!-- Por ejemplo: -->
                <div class="mb-6">
                    <label for="nombre" class="block text-sm font-medium text-slate-700 mb-2">Nombre <span class="text-red-500">*</span></label>
                    <input type="text" id="nombre" name="nombre" 
                           value="{{ old('nombre', $cliente->nombre) }}"
                           class="w-full border-slate-300 rounded-lg focus:ring-1 focus:ring-blue-500 focus:border-blue-500 @error('nombre') border-red-600 @enderror" required>
                    @error('nombre')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Resto de campos igual con old + $cliente -->

                <div class="mb-6">
                    <label for="password" class="block text-sm font-medium text-slate-700 mb-2">Nueva Contraseña (opcional)</label>
                    <input type="password" id="password" name="password"
                           class="w-full border-slate-300 rounded-lg focus:ring-1 focus:ring-blue-500 focus:border-blue-500 @error('password') border-red-600 @enderror">
                    @error('password')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-6">
                    <label for="password_confirmation" class="block text-sm font-medium text-slate-700 mb-2">Confirmar Nueva Contraseña</label>
                    <input type="password" id="password_confirmation" name="password_confirmation"
                           class="w-full border-slate-300 rounded-lg focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                </div>

                <div class="flex justify-end space-x-3 pt-6 border-t">
                    <a href="{{ route('admin.clientes.index') }}"
                       class="px-6 py-3 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold rounded-lg transition">Cancelar</a>
                    <button type="submit"
                            class="px-8 py-3 bg-green-600 hover:bg-green-700 text-white font-semibold rounded-lg shadow-md hover:shadow-lg transition">
                        Guardar Cambios
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
