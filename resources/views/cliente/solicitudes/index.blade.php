<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-bold text-2xl text-slate-800 leading-tight">
                    {{ __('Mis Solicitudes') }}
                </h2>
                <p class="text-sm text-slate-500 mt-1">
                    Gestiona todas tus solicitudes de servicio
                </p>
            </div>
            <a href="{{ route('cliente.solicitudes.create') }}" 
               class="px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg transition-all flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                </svg>
                Nueva Solicitud
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-slate-50 border-b border-slate-200">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-slate-600 uppercase">Código</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-slate-600 uppercase">Servicio</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-slate-600 uppercase">Estado</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-slate-600 uppercase">Fecha</th>
                                <th class="px-6 py-4 text-center text-xs font-semibold text-slate-600 uppercase">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200">
                            @forelse($solicitudes as $solicitud)
                            <tr class="hover:bg-slate-50">
                                <td class="px-6 py-4">
                                    <span class="text-sm font-mono font-semibold">{{ $solicitud->codigo_solicitud }}</span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-sm font-medium text-slate-900">{{ $solicitud->titulo }}</div>
                                    <div class="text-xs text-slate-500">{{ $solicitud->categoriaServicio->nombre ?? 'N/A' }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="px-3 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-700">
                                        {{ ucfirst($solicitud->estado) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm text-slate-600">
                                    {{ $solicitud->created_at->format('d/m/Y') }}
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <a href="{{ route('cliente.solicitudes.show', $solicitud->id) }}" 
                                       class="text-blue-600 hover:text-blue-700 font-semibold text-sm">
                                        Ver Detalles
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center">
                                    <p class="text-slate-500">No tienes solicitudes aún</p>
                                    <a href="{{ route('cliente.solicitudes.create') }}" 
                                       class="inline-block mt-4 px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg">
                                        Crear Mi Primera Solicitud
                                    </a>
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
