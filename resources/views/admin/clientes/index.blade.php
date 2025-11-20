<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-slate-800 leading-tight">Gestión de Clientes</h2>
    </x-slot>

    <div class="py-6 max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="mb-4 flex justify-between items-center">
            <form method="GET" action="{{ route('admin.clientes.index') }}" class="flex space-x-2">
                <input type="search" name="search" value="{{ request('search') }}" placeholder="Buscar clientes..." 
                       class="border border-slate-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" />
                <button type="submit" class="bg-blue-600 text-white px-4 rounded-lg hover:bg-blue-700 transition">Buscar</button>
            </form>
            <a href="{{ route('admin.clientes.create') }}" 
               class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
                Nuevo Cliente
            </a>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-sm font-semibold text-slate-600 uppercase">Nombre Completo</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold text-slate-600 uppercase">Correo</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold text-slate-600 uppercase">Activo</th>
                        <th class="px-4 py-3 text-right text-sm font-semibold text-slate-600 uppercase">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($clientes as $cliente)
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 py-3 text-sm font-medium text-slate-900">{{ $cliente->nombre }} {{ $cliente->apellido_paterno }} {{ $cliente->apellido_materno }}</td>
                        <td class="px-4 py-3 text-sm">{{ $cliente->email }}</td>
                        <td class="px-4 py-3 text-sm">
                            @if($cliente->activo)
                                <span class="text-green-600 font-semibold">Sí</span>
                            @else
                                <span class="text-red-600 font-semibold">No</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-right space-x-2 whitespace-nowrap">
                            <a href="{{ route('admin.clientes.edit', $cliente) }}" class="text-indigo-600 hover:text-indigo-900 font-semibold text-sm">Editar</a>
                            
                            @if($cliente->activo)
                                <form action="{{ route('admin.clientes.destroy', $cliente) }}" method="POST" class="inline-block" onsubmit="return confirm('¿Desactivar cliente?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-900 font-semibold text-sm">Desactivar</button>
                                </form>
                            @else
                                <form action="{{ route('admin.clientes.activar', $cliente) }}" method="POST" class="inline-block" onsubmit="return confirm('¿Activar cliente?');">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="text-green-600 hover:text-green-900 font-semibold text-sm">Activar</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-4 py-6 text-center text-slate-500">No se encontraron clientes.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="mt-6">
                {{ $clientes->withQueryString()->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
