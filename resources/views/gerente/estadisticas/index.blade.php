<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-slate-800 leading-tight">Estadísticas</h2>
    </x-slot>
    <div class="py-6 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

        <form method="GET" class="flex items-center space-x-3">
            <select name="periodo" onchange="this.form.submit()"
                    class="border border-gray-300 rounded px-3 py-2">
                <option value="semana" {{ $periodo == 'semana' ? 'selected' : '' }}>Última Semana</option>
                <option value="mes" {{ $periodo == 'mes' ? 'selected' : '' }}>Último Mes</option>
                <option value="trimestre" {{ $periodo == 'trimestre' ? 'selected' : '' }}>Últimos 3 Meses</option>
                <option value="año" {{ $periodo == 'año' ? 'selected' : '' }}>Último Año</option>
            </select>
        </form>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            <div class="bg-white rounded-xl shadow p-6 border border-gray-200">
                <h3 class="text-lg font-semibold mb-4">Crecimiento de Usuarios</h3>
                <table class="min-w-full border border-gray-300 rounded-lg overflow-hidden">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="text-left px-4 py-2 border-b">Fecha</th>
                            <th class="text-right px-4 py-2 border-b">Usuarios Nuevos</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($crecimientoUsuarios as $crecimiento)
                        <tr>
                            <td class="px-4 py-2 border-b">{{ \Carbon\Carbon::parse($crecimiento->fecha)->format('d/m/Y') }}</td>
                            <td class="px-4 py-2 border-b text-right font-semibold">{{ $crecimiento->total }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="bg-white rounded-xl shadow p-6 border border-gray-200">
                <h3 class="text-lg font-semibold mb-4">Tasa de Conversión</h3>
                <p class="text-3xl font-bold text-right">{{ number_format($tasaConversion, 2) }}%</p>
                <p class="text-sm text-gray-600 mt-1">Solicitudes finalizadas / Solicitudes publicadas</p>
            </div>

            <div class="bg-white rounded-xl shadow p-6 border border-gray-200">
                <h3 class="text-lg font-semibold mb-4">Tiempo Promedio de Respuesta</h3>
                <p class="text-3xl font-bold text-right">{{ number_format($tiempoPromedio->promedio_postulaciones ?? 0, 2) }}</p>
                <p class="text-sm text-gray-600 mt-1">Promedio de postulaciones recibidas por solicitud</p>
            </div>

            <div class="bg-white rounded-xl shadow p-6 border border-gray-200">
                <h3 class="text-lg font-semibold mb-4">Satisfacción General</h3>
                <p class="text-3xl font-bold text-right">{{ number_format($satisfaccion, 2) }}/5.00</p>
                <p class="text-sm text-gray-600 mt-1">Promedio de calificaciones de profesionales</p>
            </div>

        </div>
    </div>
</x-app-layout>
