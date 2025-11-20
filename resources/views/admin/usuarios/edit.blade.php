<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-slate-800 leading-tight">Editar Usuario</h2>
    </x-slot>

    <div class="py-6 max-w-4xl mx-auto sm:px-6 lg:px-8">
        <form action="{{ route('admin.usuarios.update', $usuario->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-6">
                <label for="nombre" class="block mb-2 font-semibold text-slate-700">Nombre</label>
                <input type="text" name="nombre" id="nombre" value="{{ old('nombre', $usuario->nombre) }}" required
                       class="w-full border border-slate-300 rounded-md p-2 focus:ring-2 focus:ring-blue-500 @error('nombre') border-red-500 @enderror">
                @error('nombre')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label for="apellido_paterno" class="block mb-2 font-semibold text-slate-700">Apellido Paterno</label>
                <input type="text" name="apellido_paterno" id="apellido_paterno" value="{{ old('apellido_paterno', $usuario->apellido_paterno) }}" required
                       class="w-full border border-slate-300 rounded-md p-2 focus:ring-2 focus:ring-blue-500 @error('apellido_paterno') border-red-500 @enderror">
                @error('apellido_paterno')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label for="apellido_materno" class="block mb-2 font-semibold text-slate-700">Apellido Materno</label>
                <input type="text" name="apellido_materno" id="apellido_materno" value="{{ old('apellido_materno', $usuario->apellido_materno) }}"
                       class="w-full border border-slate-300 rounded-md p-2 focus:ring-2 focus:ring-blue-500 @error('apellido_materno') border-red-500 @enderror">
                @error('apellido_materno')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label for="email" class="block mb-2 font-semibold text-slate-700">Email</label>
                <input type="email" name="email" id="email" value="{{ old('email', $usuario->email) }}" required
                       class="w-full border border-slate-300 rounded-md p-2 focus:ring-2 focus:ring-blue-500 @error('email') border-red-500 @enderror">
                @error('email')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label for="password" class="block mb-2 font-semibold text-slate-700">Nueva Contraseña (Opcional)</label>
                <input type="password" name="password" id="password"
                       class="w-full border border-slate-300 rounded-md p-2 focus:ring-2 focus:ring-blue-500 @error('password') border-red-500 @enderror">
                @error('password')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label for="password_confirmation" class="block mb-2 font-semibold text-slate-700">Confirmar Nueva Contraseña</label>
                <input type="password" name="password_confirmation" id="password_confirmation"
                       class="w-full border border-slate-300 rounded-md p-2 focus:ring-2 focus:ring-blue-500">
            </div>

            <div class="mb-6">
                <label for="roles" class="block mb-2 font-semibold text-slate-700">Roles</label>
                <select name="roles[]" id="roles" multiple required
                        class="w-full border border-slate-300 rounded-md p-2 focus:ring-2 focus:ring-blue-500 @error('roles') border-red-500 @enderror">
                    @foreach($roles as $role)
                    <option value="{{ $role->id }}" {{ in_array($role->id, old('roles', $usuario->roles->pluck('id')->toArray())) ? 'selected' : '' }}>
                        {{ ucfirst($role->nombre) }}
                    </option>
                    @endforeach
                </select>
                <p class="text-xs text-slate-500 mt-1">Mantén presionada la tecla Ctrl para seleccionar varios roles.</p>
                @error('roles')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6 flex items-center space-x-4">
                <input type="checkbox" name="activo" id="activo" value="1" {{ old('activo', $usuario->activo) ? 'checked' : '' }}>
                <label for="activo" class="font-semibold text-slate-700">Activo</label>
            </div>

            <button type="submit" class="px-6 py-3 bg-blue-600 text-white font-semibold rounded-md hover:bg-blue-700 transition">
                Guardar Cambios
            </button>
        </form>
    </div>
</x-app-layout>
