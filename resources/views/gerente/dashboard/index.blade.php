<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-slate-800 leading-tight">Dashboard Gerente</h2>
    </x-slot>
    <div class="py-6 space-y-6 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white rounded-xl shadow p-6 border border-gray-200">
                <h3 class="text-lg font-semibold mb-4">Solicitudes Totales</h3>
                <p class="text-4xl font-bold">{{ $stats['total_solicitudes'] }}</p>
            </div>
            <div class="bg-white rounded-xl shadow p-6 border border-gray-200">
                <h3 class="text-lg font-semibold mb-4">Clientes Registrados</h3>
                <p class="text-4xl font-bold">{{ $stats['total_clientes'] }}</p>
            </div>
            <div class="bg-white rounded-xl shadow p-6 border border-gray-200">
                <h3 class="text-lg font-semibold mb-4">Profesionales Activos</h3>
                <p class="text-4xl font-bold">{{ $stats['profesionales_activos'] }}</p>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow p-6 border border-gray-200 mt-6">
            <h3 class="text-lg font-semibold mb-4">Ingresos Estimados</h3>
            <p class="text-3xl font-bold">Bs. {{ number_format($stats['ingresos_estimados'], 2) }}</p>
        </div>

        <div class="mt-8">
            <h3 class="font-semibold text-xl text-gray-900 mb-2">Solicitudes Últimos 30 Días</h3>
            <div class="overflow-auto">
                <table class="min-w-full border border-gray-200 rounded-lg overflow-hidden">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="text-left px-4 py-2 border-b">Fecha</th>
                            <th class="text-right px-4 py-2 border-b">Cantidad</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($solicitudesPorDia as $dia)
                        <tr class="hover:bg-gray-100 cursor-pointer">
                            <td class="px-4 py-2 border-b">{{ \Carbon\Carbon::parse($dia->fecha)->format('d/m/Y') }}</td>
                            <td class="px-4 py-2 border-b text-right font-bold">{{ $dia->total }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-8 grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-white rounded-xl shadow p-6 border border-gray-200">
                <h3 class="text-lg font-semibold mb-4">Top Categorías</h3>
                <ul class="list-disc list-inside">
                    @foreach($topCategorias as $categoria)
                    <li>
                        {{ $categoria->categoriaServicio->nombre }} ({{ $categoria->total }})
                    </li>
                    @endforeach
                </ul>
            </div>

            <div class="bg-white rounded-xl shadow p-6 border border-gray-200">
                <h3 class="text-lg font-semibold mb-4">Top Profesionales</h3>
                <ul class="list-disc list-inside">
                    @foreach($topProfesionales as $profesional)
                    <li>
                        {{ $profesional->nombre_completo }} - {{ $profesional->profesional->trabajos_completados }} trabajos
                    </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</x-app-layout>
