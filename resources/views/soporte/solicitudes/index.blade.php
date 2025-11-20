<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-bold text-2xl text-slate-800 leading-tight">
                    Gestión de Solicitudes
                </h2>
                <p class="text-sm text-slate-500 mt-1">
                    Administra todas las solicitudes de la plataforma
                </p>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
            <div class="bg-green-50 border-2 border-green-200 rounded-xl p-4 mb-6">
                <p class="text-green-800 font-semibold">{{ session('success') }}</p>
            </div>
            @endif

            <!-- Estadísticas Rápidas -->
            <div class="grid grid-cols-1 md:grid-cols-5 gap-4 mb-6">
                <div class="bg-white rounded-xl shadow-sm border p-4">
                    <p class="text-xs text-slate-600 mb-1">Total</p>
                    <p class="text-2xl font-bold text-slate-900">{{ \App\Models\Publicacion::count() }}</p>
                </div>
                <div class="bg-white rounded-xl shadow-sm border p-4">
                    <p class="text-xs text-slate-600 mb-1">Publicadas</p>
                    <p class="text-2xl font-bold text-blue-600">{{ \App\Models\Publicacion::where('estado', 'publicada')->count() }}</p>
                </div>
                <div class="bg-white rounded-xl shadow-sm border p-4">
                    <p class="text-xs text-slate-600 mb-1">Asignadas</p>
                    <p class="text-2xl font-bold text-purple-600">{{ \App\Models\Publicacion::where('estado', 'asignada')->count() }}</p>
                </div>
                <div class="bg-white rounded-xl shadow-sm border p-4">
                    <p class="text-xs text-slate-600 mb-1">En Proceso</p>
                    <p class="text-2xl font-bold text-orange-600">{{ \App\Models\Publicacion::where('estado', 'en_proceso')->count() }}</p>
                </div>
                <div class="bg-white rounded-xl shadow-sm border p-4">
                    <p class="text-xs text-slate-600 mb-1">Finalizadas</p>
                    <p class="text-2xl font-bold text-green-600">{{ \App\Models\Publicacion::where('estado', 'finalizada')->count() }}</p>
                </div>
            </div>

            <!-- Filtros -->
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-4 mb-6">
                <form method="GET" class="flex flex-wrap gap-4">
                    <input type="text" name="codigo_solicitud" placeholder="Buscar por código..."
                           class="border-slate-300 rounded-lg text-sm flex-1 min-w-[200px]" 
                           value="{{ request('codigo_solicitud') }}">
                    
                    <select name="estado" class="border-slate-300 rounded-lg text-sm">
                        <option value="">Todos los estados</option>
                        <option value="publicada" {{ request('estado') == 'publicada' ? 'selected' : '' }}>Publicadas</option>
                        <option value="postulaciones" {{ request('estado') == 'postulaciones' ? 'selected' : '' }}>Con Postulaciones</option>
                        <option value="asignada" {{ request('estado') == 'asignada' ? 'selected' : '' }}>Asignadas</option>
                        <option value="en_proceso" {{ request('estado') == 'en_proceso' ? 'selected' : '' }}>En Proceso</option>
                        <option value="finalizada" {{ request('estado') == 'finalizada' ? 'selected' : '' }}>Finalizadas</option>
                        <option value="cancelada" {{ request('estado') == 'cancelada' ? 'selected' : '' }}>Canceladas</option>
                    </select>
                    
                    <button type="submit" class="px-6 py-2 bg-purple-600 hover:bg-purple-700 text-white font-semibold rounded-lg">
                        Filtrar
                    </button>
                    
                    @if(request()->hasAny(['codigo_solicitud', 'estado']))
                    <a href="{{ route('soporte.solicitudes.index') }}" 
                       class="px-6 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold rounded-lg">
                        Limpiar
                    </a>
                    @endif
                </form>
            </div>

            <!-- Lista -->
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-slate-50 border-b">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-slate-600 uppercase">Código</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-slate-600 uppercase">Solicitud</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-slate-600 uppercase">Cliente</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-slate-600 uppercase">Estado</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-slate-600 uppercase">Fecha</th>
                                <th class="px-6 py-4 text-center text-xs font-semibold text-slate-600 uppercase">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y">
                            @forelse($solicitudes as $solicitud)
                            <tr class="hover:bg-slate-50">
                                <td class="px-6 py-4">
                                    <span class="font-mono text-sm font-semibold">{{ $solicitud->codigo_solicitud }}</span>
                                </td>
                                <td class="px-6 py-4">
                                    <p class="font-semibold text-slate-900">{{ $solicitud->titulo }}</p>
                                    <p class="text-sm text-slate-600">{{ $solicitud->categoriaServicio->nombre }}</p>
                                </td>
                                <td class="px-6 py-4 text-sm">{{ $solicitud->cliente->nombre_completo }}</td>
                                <td class="px-6 py-4">
                                    @php
                                        $estadoColors = [
                                            'publicada' => 'bg-blue-100 text-blue-700',
                                            'postulaciones' => 'bg-indigo-100 text-indigo-700',
                                            'asignada' => 'bg-purple-100 text-purple-700',
                                            'en_proceso' => 'bg-orange-100 text-orange-700',
                                            'finalizada' => 'bg-green-100 text-green-700',
                                            'cancelada' => 'bg-red-100 text-red-700',
                                        ];
                                        $colorClass = $estadoColors[$solicitud->estado] ?? 'bg-gray-100 text-gray-700';
                                    @endphp
                                    <span class="px-3 py-1 inline-flex text-xs font-semibold rounded-full {{ $colorClass }}">
                                        {{ ucfirst($solicitud->estado) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm text-slate-600">
                                    {{ $solicitud->created_at->format('d/m/Y') }}
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <a href="{{ route('soporte.solicitudes.show', $solicitud->id) }}" 
                                       class="text-blue-600 hover:text-blue-700 font-semibold text-sm">
                                        Ver Detalles
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center text-slate-500">
                                    No hay solicitudes para mostrar
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($solicitudes->hasPages())
                <div class="px-6 py-4 border-t">
                    {{ $solicitudes->links() }}
                </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
