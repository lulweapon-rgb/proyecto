<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-slate-800 leading-tight">Crear Usuario</h2>
    </x-slot>

    <div class="py-6 max-w-4xl mx-auto sm:px-6 lg:px-8">

        <form action="{{ route('gerente.usuarios.store') }}" method="POST">
            @csrf

            <div class="mb-6">
                <label class="block mb-2 font-semibold text-slate-700" for="nombre">Nombre</label>
                <input type="text" id="nombre" name="nombre" value="{{ old('nombre') }}" required
                       class="w-full border border-slate-300 rounded-md px-3 py-2 focus:ring-2 focus:ring-blue-500">
                @error('nombre')
                    <p class="text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label class="block mb-2 font-semibold text-slate-700" for="apellido_paterno">Apellido Paterno</label>
                <input type="text" id="apellido_paterno" name="apellido_paterno" value="{{ old('apellido_paterno') }}" required
                       class="w-full border border-slate-300 rounded-md px-3 py-2 focus:ring-2 focus:ring-blue-500">
                @error('apellido_paterno')
                    <p class="text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label class="block mb-2 font-semibold text-slate-700" for="apellido_materno">Apellido Materno</label>
                <input type="text" id="apellido_materno" name="apellido_materno" value="{{ old('apellido_materno') }}"
                       class="w-full border border-slate-300 rounded-md px-3 py-2 focus:ring-2 focus:ring-blue-500">
                @error('apellido_materno')
                    <p class="text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label class="block mb-2 font-semibold text-slate-700" for="email">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required
                       class="w-full border border-slate-300 rounded-md px-3 py-2 focus:ring-2 focus:ring-blue-500">
                @error('email')
                    <p class="text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label class="block mb-2 font-semibold text-slate-700" for="password">Contraseña</label>
                <input type="password" id="password" name="password" required
                       class="w-full border border-slate-300 rounded-md px-3 py-2 focus:ring-2 focus:ring-blue-500">
                @error('password')
                    <p class="text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label class="block mb-2 font-semibold text-slate-700" for="roles">Asignar Roles</label>
                <select id="roles" name="roles[]" multiple required
                        class="w-full border border-slate-300 rounded-md px-3 py-2 focus:ring-2 focus:ring-blue-500">
                    @foreach($roles as $role)
                    <option value="{{ $role->id }}" {{ in_array($role->id, old('roles', [])) ? 'selected' : '' }}>
                        {{ ucfirst($role->nombre) }}
                    </option>
                    @endforeach
                </select>
                @error('roles')
                    <p class="text-red-600 mt-1">{{ $message }}</p>
                @enderror
                <p class="text-xs text-slate-500 mt-1">Mantén presionada la tecla Ctrl para seleccionar varios roles.</p>
            </div>

            <button type="submit"
                    class="px-6 py-3 bg-green-600 text-white rounded-lg font-semibold hover:bg-green-700 transition duration-300">
                Crear Usuario
            </button>
        </form>
    </div>
</x-app-layout>
