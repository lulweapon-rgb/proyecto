<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-slate-800 leading-tight">
            Gestión de Usuarios
        </h2>
    </x-slot>

    <div class="py-6 max-w-7xl mx-auto sm:px-6 lg:px-8">

        <a href="{{ route('gerente.usuarios.create') }}" 
           class="mb-6 inline-block px-6 py-3 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700">
            Crear Nuevo Usuario
        </a>

        <div class="overflow-x-auto bg-white rounded-xl shadow-sm border border-slate-200">
            <table class="w-full divide-y divide-slate-200">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase">Nombre</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase">Email</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase">Rol</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase">Estado</th>
                        <th class="px-6 py-3 text-center text-xs font-semibold text-slate-600 uppercase">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @foreach($usuarios as $usuario)
                    <tr>
                        <td class="px-6 py-4">{{ $usuario->nombre_completo }}</td>
                        <td class="px-6 py-4">{{ $usuario->email }}</td>
                        <td class="px-6 py-4">{{ $usuario->roles->pluck('nombre')->join(', ') }}</td>
                        <td class="px-6 py-4">
                            @if($usuario->activo)
                            <span class="inline-block px-3 py-1 rounded-full text-green-700 bg-green-100 text-xs">Activo</span>
                            @else
                            <span class="inline-block px-3 py-1 rounded-full text-red-700 bg-red-100 text-xs">Inactivo</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-center space-x-3">
                            <a href="{{ route('gerente.usuarios.edit', $usuario->id) }}" 
                               class="text-blue-600 hover:text-blue-800 font-semibold text-sm">Editar</a>
                            <form action="{{ route('gerente.usuarios.destroy', $usuario->id) }}" method="POST" class="inline-block" 
                                  onsubmit="return confirm('¿Seguro que deseas eliminar este usuario?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800 font-semibold text-sm">
                                    Eliminar
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="p-4">
                {{ $usuarios->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
