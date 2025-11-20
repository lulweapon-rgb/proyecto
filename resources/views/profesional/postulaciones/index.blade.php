<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-bold text-2xl text-slate-800 leading-tight">
                    {{ __('Mis Postulaciones') }}
                </h2>
                <p class="text-sm text-slate-500 mt-1">
                    Seguimiento de todas tus postulaciones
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
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
                <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
                    <p class="text-sm text-slate-600 mb-1">Total</p>
                    <p class="text-3xl font-bold text-slate-900">{{ $postulaciones->total() }}</p>
                </div>
                <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
                    <p class="text-sm text-slate-600 mb-1">Pendientes</p>
                    <p class="text-3xl font-bold text-yellow-600">
                        {{ \App\Models\Postulacion::where('profesional_id', auth()->id())->where('estado', 'pendiente')->count() }}
                    </p>
                </div>
                <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
                    <p class="text-sm text-slate-600 mb-1">Aceptadas</p>
                    <p class="text-3xl font-bold text-green-600">
                        {{ \App\Models\Postulacion::where('profesional_id', auth()->id())->where('estado', 'aceptada')->count() }}
                    </p>
                </div>
                <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
                    <p class="text-sm text-slate-600 mb-1">Rechazadas</p>
                    <p class="text-3xl font-bold text-red-600">
                        {{ \App\Models\Postulacion::where('profesional_id', auth()->id())->where('estado', 'rechazada')->count() }}
                    </p>
                </div>
            </div>

            <!-- Lista de Postulaciones -->
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-slate-50 border-b border-slate-200">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-slate-600 uppercase">Publicación</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-slate-600 uppercase">Tu Oferta</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-slate-600 uppercase">Estado</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-slate-600 uppercase">Fecha</th>
                                <th class="px-6 py-4 text-center text-xs font-semibold text-slate-600 uppercase">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200">
                            @forelse($postulaciones as $postulacion)
                            <tr class="hover:bg-slate-50">
                                <td class="px-6 py-4">
                                    <div>
                                        <p class="font-semibold text-slate-900">{{ $postulacion->publicacion->titulo }}</p>
                                        <p class="text-sm text-slate-600">{{ $postulacion->publicacion->categoriaServicio->nombre }}</p>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div>
                                        <p class="font-semibold text-green-600">Bs. {{ number_format($postulacion->precio_propuesto, 2) }}</p>
                                        <p class="text-sm text-slate-600">{{ $postulacion->dias_estimados }} días</p>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    @php
                                        $estadoColors = [
                                            'pendiente' => 'bg-yellow-100 text-yellow-700 border-yellow-200',
                                            'aceptada' => 'bg-green-100 text-green-700 border-green-200',
                                            'rechazada' => 'bg-red-100 text-red-700 border-red-200',
                                            'cancelada' => 'bg-gray-100 text-gray-700 border-gray-200',
                                        ];
                                        $colorClass = $estadoColors[$postulacion->estado] ?? 'bg-gray-100 text-gray-700';
                                    @endphp
                                    <span class="px-3 py-1 inline-flex text-xs font-semibold rounded-full border {{ $colorClass }}">
                                        {{ ucfirst($postulacion->estado) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm text-slate-600">
                                    {{ $postulacion->created_at->format('d/m/Y') }}
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <div class="flex items-center justify-center space-x-2">
                                        <a href="{{ route('profesional.publicaciones.show', $postulacion->publicacion_id) }}" 
                                           class="text-blue-600 hover:text-blue-700 font-semibold text-sm">
                                            Ver
                                        </a>
                                        @if($postulacion->estado === 'pendiente')
                                        <form action="{{ route('profesional.postulaciones.destroy', $postulacion->id) }}" 
                                              method="POST" 
                                              onsubmit="return confirm('¿Seguro que deseas cancelar esta postulación?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-700 font-semibold text-sm">
                                                Cancelar
                                            </button>
                                        </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center">
                                    <svg class="w-16 h-16 text-slate-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                    </svg>
                                    <p class="text-slate-500">No has enviado ninguna postulación aún</p>
                                    <a href="{{ route('profesional.publicaciones.index') }}" 
                                       class="inline-block mt-4 px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg">
                                        Ver Publicaciones Disponibles
                                    </a>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($postulaciones->hasPages())
                <div class="px-6 py-4 border-t">
                    {{ $postulaciones->links() }}
                </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
