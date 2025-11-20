<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-bold text-2xl text-slate-800 leading-tight">Gestión de Usuarios</h2>
            <a href="{{ route('admin.usuarios.create') }}" 
               class="px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg">
                Crear Usuario
            </a>
        </div>
    </x-slot>

    <div class="py-6 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        @if(session('success'))
        <div class="bg-green-50 border-2 border-green-200 rounded-xl p-4 mb-6">
            <p class="text-green-800 font-semibold">{{ session('success') }}</p>
        </div>
        @endif

        <!-- Filtros -->
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-4 mb-6">
            <form method="GET" class="flex flex-wrap gap-4">
                <input type="text" name="search" placeholder="Buscar por nombre o email..." 
                       value="{{ request('search') }}"
                       class="flex-1 min-w-[250px] border-slate-300 rounded-lg text-sm">
                
                <select name="role" class="border-slate-300 rounded-lg text-sm">
                    <option value="">Todos los roles</option>
                    @foreach($roles as $role)
                    <option value="{{ $role->nombre }}" {{ request('role') == $role->nombre ? 'selected' : '' }}>
                        {{ ucfirst($role->nombre) }}
                    </option>
                    @endforeach
                </select>
                
                <button type="submit" class="px-6 py-2 bg-purple-600 hover:bg-purple-700 text-white font-semibold rounded-lg">
                    Filtrar
                </button>
                
                @if(request()->hasAny(['search', 'role']))
                <a href="{{ route('admin.usuarios.index') }}" 
                   class="px-6 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold rounded-lg">
                    Limpiar
                </a>
                @endif
            </form>
        </div>

        <!-- Tabla de Usuarios -->
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-slate-50 border-b">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-slate-600 uppercase">Usuario</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-slate-600 uppercase">Email</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-slate-600 uppercase">Roles</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-slate-600 uppercase">Estado</th>
                            <th class="px-6 py-4 text-center text-xs font-semibold text-slate-600 uppercase">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse($usuarios as $usuario)
                        <tr class="hover:bg-slate-50">
                            <td class="px-6 py-4">
                                <div class="flex items-center">
                                    <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-blue-600 rounded-full flex items-center justify-center text-white font-bold mr-3">
                                        {{ substr($usuario->nombre, 0, 1) }}
                                    </div>
                                    <div>
                                        <p class="font-semibold text-slate-900">{{ $usuario->nombre_completo }}</p>
                                        <p class="text-xs text-slate-500">{{ $usuario->telefono ?? 'Sin teléfono' }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-sm text-slate-600">{{ $usuario->email }}</td>
                            <td class="px-6 py-4">
                                <div class="flex flex-wrap gap-1">
                                    @foreach($usuario->roles as $role)
                                    <span class="px-2 py-1 bg-purple-100 text-purple-700 text-xs font-semibold rounded-full">
                                        {{ ucfirst($role->nombre) }}
                                    </span>
                                    @endforeach
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                @if($usuario->activo)
                                <span class="px-3 py-1 bg-green-100 text-green-700 text-xs font-semibold rounded-full">Activo</span>
                                @else
                                <span class="px-3 py-1 bg-red-100 text-red-700 text-xs font-semibold rounded-full">Inactivo</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center space-x-3">
                                <a href="{{ route('admin.usuarios.edit', $usuario->id) }}" 
                                   class="text-blue-600 hover:text-blue-800 font-semibold text-sm">
                                    Editar
                                </a>
                                <form action="{{ route('admin.usuarios.destroy', $usuario->id) }}" 
                                      method="POST" 
                                      class="inline-block"
                                      onsubmit="return confirm('¿Seguro que deseas desactivar este usuario?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800 font-semibold text-sm">
                                        Desactivar
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-slate-500">
                                No hay usuarios registrados
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($usuarios->hasPages())
            <div class="px-6 py-4 border-t">
                {{ $usuarios->links() }}
            </div>
            @endif
        </div>

    </div>
</x-app-layout>