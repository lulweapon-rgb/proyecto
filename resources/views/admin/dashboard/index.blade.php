<x-app-layout>
<x-slot name="header">
<h2 class="font-bold text-2xl text-slate-800 leading-tight">Panel de Administración</h2>
</x-slot>
<div class="py-6 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    
    <!-- Estadísticas -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl shadow-lg p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm opacity-90">Total Usuarios</p>
                    <p class="text-4xl font-bold mt-2">{{ $stats['total_usuarios'] }}</p>
                </div>
                <svg class="w-12 h-12 opacity-75" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z"/>
                </svg>
            </div>
        </div>

        <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-xl shadow-lg p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm opacity-90">Usuarios Activos</p>
                    <p class="text-4xl font-bold mt-2">{{ $stats['usuarios_activos'] }}</p>
                </div>
                <svg class="w-12 h-12 opacity-75" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                </svg>
            </div>
        </div>

        <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl shadow-lg p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm opacity-90">Total Solicitudes</p>
                    <p class="text-4xl font-bold mt-2">{{ $stats['total_solicitudes'] }}</p>
                </div>
                <svg class="w-12 h-12 opacity-75" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z"/>
                    <path fill-rule="evenodd" d="M4 5a2 2 0 012-2 3 3 0 003 3h2a3 3 0 003-3 2 2 0 012 2v11a2 2 0 01-2 2H6a2 2 0 01-2-2V5zm3 4a1 1 0 000 2h.01a1 1 0 100-2H7zm3 0a1 1 0 000 2h3a1 1 0 100-2h-3zm-3 4a1 1 0 100 2h.01a1 1 0 100-2H7zm3 0a1 1 0 100 2h3a1 1 0 100-2h-3z" clip-rule="evenodd"/>
                </svg>
            </div>
        </div>

        <div class="bg-gradient-to-br from-orange-500 to-orange-600 rounded-xl shadow-lg p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm opacity-90">Solicitudes Hoy</p>
                    <p class="text-4xl font-bold mt-2">{{ $stats['solicitudes_hoy'] }}</p>
                </div>
                <svg class="w-12 h-12 opacity-75" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"/>
                </svg>
            </div>
        </div>
        <div class="bg-gradient-to-br from-teal-500 to-teal-600 rounded-xl shadow-lg p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm opacity-90">Soportes Activos</p>
                    <p class="text-4xl font-bold mt-2">{{ $stats['soportes_activos'] }}</p>
                </div>
                <svg class="w-12 h-12 opacity-75" fill="currentColor" viewBox="0 0 20 20">
                    <!-- Icono representativo de soporte -->
                    <path d="M2 5a2 2 0 012-2h12a2 2 0 012 2v10a2 2 0 01-2 2H4a2 2 0 01-2-2V5z"/>
                </svg>
            </div>
        </div>
    </div>

    <!-- Usuarios por Rol -->
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 mb-8">
        <h3 class="text-lg font-bold text-slate-800 mb-4">Usuarios por Rol</h3>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            @foreach($usuariosPorRol as $rol)
            <div class="bg-slate-50 rounded-lg p-4 text-center">
                <p class="text-2xl font-bold text-slate-900">{{ $rol->total }}</p>
                <p class="text-sm text-slate-600 mt-1">{{ ucfirst($rol->nombre) }}</p>
            </div>
            @endforeach
        </div>
    </div>

    <!-- Actividad Reciente -->
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
        <h3 class="text-lg font-bold text-slate-800 mb-4">Actividad Reciente</h3>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-slate-50 border-b">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-slate-600 uppercase">Código</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-slate-600 uppercase">Título</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-slate-600 uppercase">Cliente</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-slate-600 uppercase">Categoría</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-slate-600 uppercase">Fecha</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @foreach($actividadReciente as $actividad)
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 py-3 text-sm font-mono">{{ $actividad->codigo_solicitud }}</td>
                        <td class="px-4 py-3 text-sm">{{ $actividad->titulo }}</td>
                        <td class="px-4 py-3 text-sm">{{ $actividad->cliente->nombre_completo }}</td>
                        <td class="px-4 py-3 text-sm">{{ $actividad->categoriaServicio->nombre }}</td>
                        <td class="px-4 py-3 text-sm">{{ $actividad->created_at->diffForHumans() }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</div>
</x-app-layout>