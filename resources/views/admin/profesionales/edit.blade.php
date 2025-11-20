<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-slate-800 leading-tight">Editar Profesional</h2>
    </x-slot>

    <div class="py-6 max-w-4xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-8">
            <form action="{{ route('admin.profesionales.update', $profesional) }}" method="POST">
                @csrf
                @method('PUT')

                <!-- Campos Usuario -->
                <div class="mb-6">
                    <label for="nombre" class="block text-sm font-medium text-slate-700 mb-2">Nombre <span class="text-red-500">*</span></label>
                    <input type="text" id="nombre" name="nombre" value="{{ old('nombre', $profesional->user->nombre) }}"
                           class="w-full border-slate-300 rounded-lg focus:ring-1 focus:ring-blue-500 focus:border-blue-500 @error('nombre') border-red-600 @enderror" required>
                    @error('nombre')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>

                <!-- Añade los demás campos usuario igual que en create -->

                <!-- Campos Profesionales -->
                <div class="mb-6">
                    <label for="nivel_educativo" class="block text-sm font-medium text-slate-700 mb-2">Nivel Educativo</label>
                    <select id="nivel_educativo" name="nivel_educativo" class="w-full border-slate-300 rounded-lg focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Seleccione</option>
                        <option value="primaria" {{ old('nivel_educativo', $profesional->nivel_educativo) == 'primaria' ? 'selected' : '' }}>Primaria</option>
                        <option value="secundaria" {{ old('nivel_educativo', $profesional->nivel_educativo) == 'secundaria' ? 'selected' : '' }}>Secundaria</option>
                        <option value="tecnico" {{ old('nivel_educativo', $profesional->nivel_educativo) == 'tecnico' ? 'selected' : '' }}>Técnico</option>
                        <option value="universitario" {{ old('nivel_educativo', $profesional->nivel_educativo) == 'universitario' ? 'selected' : '' }}>Universitario</option>
                        <option value="posgrado" {{ old('nivel_educativo', $profesional->nivel_educativo) == 'posgrado' ? 'selected' : '' }}>Posgrado</option>
                    </select>
                    @error('nivel_educativo')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>

                <div class="mb-6">
                    <label for="titulo_profesional" class="block text-sm font-medium text-slate-700 mb-2">Título Profesional</label>
                    <input type="text" id="titulo_profesional" name="titulo_profesional" value="{{ old('titulo_profesional', $profesional->titulo_profesional) }}"
                           class="w-full border-slate-300 rounded-lg focus:ring-1 focus:ring-blue-500 focus:border-blue-500 @error('titulo_profesional') border-red-600 @enderror">
                    @error('titulo_profesional')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>

                <!-- Más campos para otras propiedades profesionales -->

                <div class="flex justify-end space-x-3 pt-6 border-t">
                    <a href="{{ route('admin.profesionales.index') }}"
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
