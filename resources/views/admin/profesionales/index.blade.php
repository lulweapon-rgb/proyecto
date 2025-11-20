<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-slate-800 leading-tight">Gestión de Profesionales</h2>
    </x-slot>

    <div class="py-6 max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="mb-4 flex justify-between items-center">
            <form method="GET" action="{{ route('admin.profesionales.index') }}" class="flex space-x-2">
                <input type="search" name="search" value="{{ request('search') }}" placeholder="Buscar profesionales..." 
                       class="border border-slate-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" />
                <button type="submit" class="bg-blue-600 text-white px-4 rounded-lg hover:bg-blue-700 transition">Buscar</button>
            </form>
            <a href="{{ route('admin.profesionales.create') }}" 
               class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
                Nuevo Profesional
            </a>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-sm font-semibold text-slate-600 uppercase">Nombre Completo</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold text-slate-600 uppercase">Email</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold text-slate-600 uppercase">Nivel Educativo</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold text-slate-600 uppercase">Activo</th>
                        <th class="px-4 py-3 text-right text-sm font-semibold text-slate-600 uppercase">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($profesionales as $profesional)
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 py-3 text-sm font-medium text-slate-900">
                            {{ $profesional->user->nombre }} {{ $profesional->user->apellido_paterno }} {{ $profesional->user->apellido_materno }}
                        </td>
                        <td class="px-4 py-3 text-sm">{{ $profesional->user->email }}</td>
                        <td class="px-4 py-3 text-sm">{{ ucfirst($profesional->nivel_educativo ?? 'N/A') }}</td>
                        <td class="px-4 py-3 text-sm">
                            @if($profesional->user->activo)
                                <span class="text-green-600 font-semibold">Sí</span>
                            @else
                                <span class="text-red-600 font-semibold">No</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-right space-x-2 whitespace-nowrap">
                            <a href="{{ route('admin.profesionales.edit', $profesional) }}" 
                               class="text-indigo-600 hover:text-indigo-900 font-semibold text-sm">Editar</a>
                            @if($profesional->user->activo)
                                <form action="{{ route('admin.profesionales.destroy', $profesional) }}" method="POST" class="inline-block" onsubmit="return confirm('¿Desactivar profesional?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-900 font-semibold text-sm">Desactivar</button>
                                </form>
                            @else
                                <form action="{{ route('admin.profesionales.activar', $profesional) }}" method="POST" class="inline-block" onsubmit="return confirm('¿Activar profesional?');">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="text-green-600 hover:text-green-900 font-semibold text-sm">Activar</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-4 py-6 text-center text-slate-500">No se encontraron profesionales.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="mt-6">
                {{ $profesionales->withQueryString()->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
