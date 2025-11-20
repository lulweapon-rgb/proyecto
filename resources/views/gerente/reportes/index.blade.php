<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-slate-800 leading-tight">Reportes</h2>
    </x-slot>
    <div class="py-6 space-y-6 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <form method="GET" class="flex items-center space-x-3">
            <select name="tipo" class="border border-gray-300 rounded px-3 py-2" onchange="this.form.submit()">
                <option value="solicitudes" {{ $tipoReporte == 'solicitudes' ? 'selected' : '' }}>Solicitudes</option>
                <option value="profesionales" {{ $tipoReporte == 'profesionales' ? 'selected' : '' }}>Profesionales</option>
                <option value="clientes" {{ $tipoReporte == 'clientes' ? 'selected' : '' }}>Clientes</option>
                <option value="financiero" {{ $tipoReporte == 'financiero' ? 'selected' : '' }}>Financiero</option>
            </select>

            <label for="fecha_inicio" class="font-semibold">Desde:</label>
            <input type="date" id="fecha_inicio" name="fecha_inicio" value="{{ $fechaInicio }}" class="border border-gray-300 rounded px-3 py-2">

            <label for="fecha_fin" class="font-semibold">Hasta:</label>
            <input type="date" id="fecha_fin" name="fecha_fin" value="{{ $fechaFin }}" class="border border-gray-300 rounded px-3 py-2">

            <button type="submit" class="bg-purple-600 hover:bg-purple-700 text-white font-semibold rounded px-4 py-2">Filtrar</button>
        </form>

        <div class="mt-6">
            @if($tipoReporte == 'solicitudes')
            <h3 class="text-lg font-semibold mb-3">Solicitudes por Estado</h3>
            <ul class="list-disc list-inside mb-6">
                @foreach($data['por_estado'] as $porEstado)
                <li>{{ ucfirst($porEstado->estado) }}: {{ $porEstado->total }}</li>
                @endforeach
            </ul>

            <h3 class="text-lg font-semibold mb-3">Solicitudes por Categoría</h3>
            <ul class="list-disc list-inside mb-6">
                @foreach($data['por_categoria'] as $porCategoria)
                <li>{{ $porCategoria->categoriaServicio ? $porCategoria->categoriaServicio->nombre : 'N/A' }}: {{ $porCategoria->total }}</li>
                @endforeach
            </ul>

            <h3 class="text-lg font-semibold mb-3">Tiempo Promedio en Días (Finalizadas)</h3>
            <p>{{ number_format($data['tiempo_promedio']->dias, 2) ?? 'N/A' }}</p>
            @elseif($tipoReporte == 'profesionales')
            <h3 class="text-lg font-semibold mb-3">Ranking de Profesionales</h3>
            <ul class="list-disc list-inside mb-6">
                @foreach($data['ranking'] as $prof)
                <li>{{ $prof->nombre_completo }} - {{ $prof->profesional->trabajos_completados }} trabajos</li>
                @endforeach
            </ul>

            <h3 class="text-lg font-semibold mb-3">Disponibilidad</h3>
            <ul class="list-disc list-inside mb-6">
                @foreach($data['por_disponibilidad'] as $disponible)
                <li>{{ $disponible->disponible ? 'Disponible' : 'No Disponible' }}: {{ $disponible->total }}</li>
                @endforeach
            </ul>

            <h3 class="text-lg font-semibold mb-3">Calificación Promedio</h3>
            <p>{{ number_format($data['promedio_calificacion'], 2) }}</p>
            @elseif($tipoReporte == 'clientes')
            <h3 class="text-lg font-semibold mb-3">Clientes más Activos</h3>
            <ul class="list-disc list-inside mb-6">
                @foreach($data['mas_activos'] as $cliente)
                <li>{{ $cliente->nombre_completo }} - {{ $cliente->cliente->solicitudes_realizadas }} solicitudes</li>
                @endforeach
            </ul>

            <h3 class="text-lg font-semibold mb-3">Clientes Nuevos del Mes</h3>
            <p>{{ $data['nuevos_mes'] }}</p>
            @elseif($tipoReporte == 'financiero')
            <h3 class="text-lg font-semibold mb-3">Ingresos Totales</h3>
            <p>Bs. {{ number_format($data['ingresos_total'], 2) }}</p>

            <h3 class="text-lg font-semibold mb-3">Promedio por Solicitud</h3>
            <p>Bs. {{ number_format($data['promedio_por_solicitud'], 2) }}</p>

            <h3 class="text-lg font-semibold mb-3">Ingresos por Categoría</h3>
            <ul class="list-disc list-inside mb-6">
                @foreach($data['por_categoria'] as $cat)
                <li>{{ $cat->categoriaServicio ? $cat->categoriaServicio->nombre : 'N/A' }}: Bs. {{ number_format($cat->total, 2) }}</li>
                @endforeach
            </ul>
            @endif
        </div>

    </div>
</x-app-layout>
