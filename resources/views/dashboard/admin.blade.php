<!-- Dashboard Administrador - Oficios Bolivia -->
<div class="space-y-8">
    
    <!-- Gestión de Usuarios -->
    <div>
        <div class="flex items-center mb-6">
            <div class="w-1 h-8 bg-gradient-to-b from-orange-600 to-orange-800 rounded-full mr-3"></div>
            <h4 class="text-xl font-bold text-slate-800">Gestión de Usuarios</h4>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            
            <!-- Clientes -->
            <div class="group bg-white border-2 border-blue-100 rounded-xl p-6 hover:border-blue-300 hover:shadow-xl transition-all duration-300">
                <div class="flex items-center justify-between mb-4">
                    <h5 class="font-bold text-lg text-blue-800">Clientes</h5>
                    <div class="w-14 h-14 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                    </div>
                </div>
                
                <div class="mb-4">
                    <div class="flex items-baseline">
                        <span class="text-3xl font-bold text-blue-900">{{ \App\Models\User::whereHas('roles', fn($q) => $q->where('nombre', 'cliente'))->count() }}</span>
                        <span class="ml-2 text-sm text-blue-600">registrados</span>
                    </div>
                </div>
                
                <div class="space-y-3">
                    <a href="{{ route('admin.clientes.index') }}" 
                       class="flex items-center justify-center w-full bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white py-3 px-4 rounded-lg text-sm font-semibold shadow-md hover:shadow-lg transition-all">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                        Ver Clientes
                    </a>
                    <a href="{{ route('admin.clientes.create') }}" 
                       class="flex items-center justify-center w-full bg-blue-50 hover:bg-blue-100 text-blue-700 py-3 px-4 rounded-lg text-sm font-semibold border-2 border-blue-200 hover:border-blue-300 transition-all">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                        </svg>
                        Nuevo Cliente
                    </a>
                </div>
            </div>

            <!-- Profesionales -->
            <div class="group bg-white border-2 border-green-100 rounded-xl p-6 hover:border-green-300 hover:shadow-xl transition-all duration-300">
                <div class="flex items-center justify-between mb-4">
                    <h5 class="font-bold text-lg text-green-800">Profesionales</h5>
                    <div class="w-14 h-14 bg-gradient-to-br from-green-500 to-green-600 rounded-xl flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                    </div>
                </div>
                
                <div class="mb-4">
                    <div class="flex items-baseline">
                        <span class="text-3xl font-bold text-green-900">{{ \App\Models\User::whereHas('roles', fn($q) => $q->where('nombre', 'profesional'))->count() }}</span>
                        <span class="ml-2 text-sm text-green-600">activos</span>
                    </div>
                </div>
                
                <div class="space-y-3">
                    <a href="{{ route('admin.profesionales.index') }}" 
                       class="flex items-center justify-center w-full bg-gradient-to-r from-green-600 to-green-700 hover:from-green-700 hover:to-green-800 text-white py-3 px-4 rounded-lg text-sm font-semibold shadow-md hover:shadow-lg transition-all">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                        Ver Profesionales
                    </a>
                    <a href="{{ route('admin.profesionales.create') }}" 
                       class="flex items-center justify-center w-full bg-green-50 hover:bg-green-100 text-green-700 py-3 px-4 rounded-lg text-sm font-semibold border-2 border-green-200 hover:border-green-300 transition-all">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                        </svg>
                        Nuevo Profesional
                    </a>
                </div>
            </div>
            <!-- SOPORTE -->
            <div class="group bg-white border-2 border-purple-100 rounded-xl p-6 hover:border-purple-300 hover:shadow-xl transition-all duration-300"> 
                <div class="flex items-center justify-between mb-4">
                    <h5 class="font-bold text-lg text-purple-800">Soportes</h5> 
                    <div class="w-14 h-14 bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform"> 
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"> 
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"/> 
                        </svg> 
            
                    </div> 
                </div>
                <div class="mb-4">
                    <div class="flex items-baseline">
                        <span class="text-3xl font-bold text-purple-900">{{ \App\Models\User::whereHas('roles', fn($q) => $q->where('nombre', 'soporte'))->where('activo', true)->count() }}</span>
                        <span class="ml-2 text-sm text-purple-600">activos</span>
                    </div>
                </div>

                <div class="space-y-3">
                    <a href="{{ route('admin.soportes.index') }}" 
                    class="flex items-center justify-center w-full bg-gradient-to-r from-purple-600 to-purple-700 hover:from-purple-700 hover:to-purple-800 text-white py-3 px-4 rounded-lg text-sm font-semibold shadow-md hover:shadow-lg transition-all">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"/>
                        </svg>
                        Ver Soportes
                    </a>
                    <a href="{{ route('admin.soportes.create') }}" 
                    class="flex items-center justify-center w-full bg-purple-50 hover:bg-purple-100 text-purple-700 py-3 px-4 rounded-lg text-sm font-semibold border-2 border-purple-200 hover:border-purple-300 transition-all">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                        </svg>
                        Nuevo Soporte
                    </a>
                </div>
            </div>

        </div>
    </div>

    <!-- Gestión de Publicaciones -->
    <div>
        <div class="flex items-center mb-6">
            <div class="w-1 h-8 bg-gradient-to-b from-indigo-600 to-purple-600 rounded-full mr-3"></div>
            <h4 class="text-xl font-bold text-slate-800">Gestión de Publicaciones</h4>
        </div>
        
        <div class="bg-white border-2 border-indigo-100 rounded-xl p-8 hover:border-indigo-300 hover:shadow-xl transition-all duration-300 group">
            <div class="flex flex-col md:flex-row items-center justify-between gap-6">
                
                <div class="flex items-center space-x-4 flex-1">
                    <div class="w-16 h-16 bg-gradient-to-br from-indigo-500 to-indigo-600 rounded-xl flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                        </svg>
                    </div>
                    <div>
                        <h5 class="font-bold text-xl text-indigo-800 mb-1">Todas las Publicaciones</h5>
                        <p class="text-sm text-slate-600">Supervisa todas las solicitudes de la plataforma</p>
                        <div class="mt-2 flex items-center space-x-4">
                            <span class="text-2xl font-bold text-indigo-600">{{ \App\Models\Publicacion::count() }}</span>
                            <span class="text-sm text-slate-500">total</span>
                            <span class="px-2 py-1 bg-yellow-100 text-yellow-700 rounded-full text-xs font-semibold">
                                {{ \App\Models\Publicacion::where('estado', 'pendiente')->count() }} pendientes
                            </span>
                        </div>
                    </div>
                </div>

                <a href="#" 
                   class="flex items-center justify-center bg-gradient-to-r from-indigo-600 to-indigo-700 hover:from-indigo-700 hover:to-indigo-800 text-white py-4 px-8 rounded-xl font-semibold shadow-lg hover:shadow-xl transition-all group">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                    </svg>
                    Ver Publicaciones
                    <svg class="w-5 h-5 ml-2 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>

            </div>
        </div>
    </div>

    <!-- Estadísticas Rápidas -->
    <div>
        <div class="flex items-center mb-6">
            <div class="w-1 h-8 bg-gradient-to-b from-slate-600 to-slate-800 rounded-full mr-3"></div>
            <h4 class="text-xl font-bold text-slate-800">Estadísticas Rápidas</h4>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            
            <!-- Total Usuarios -->
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 hover:shadow-lg transition-all">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-600 mb-1">Total Usuarios</p>
                        <h4 class="text-3xl font-bold text-slate-900">{{ \App\Models\User::count() }}</h4>
                        <p class="text-sm text-green-600 mt-2 flex items-center">
                            <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M12 7a1 1 0 110-2h5a1 1 0 011 1v5a1 1 0 11-2 0V8.414l-4.293 4.293a1 1 0 01-1.414 0L8 10.414l-4.293 4.293a1 1 0 01-1.414-1.414l5-5a1 1 0 011.414 0L11 10.586 14.586 7H12z" clip-rule="evenodd"/>
                            </svg>
                            En la plataforma
                        </p>
                    </div>
                    <div class="w-14 h-14 bg-gradient-to-br from-slate-500 to-slate-600 rounded-xl flex items-center justify-center shadow-lg">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Publicaciones Activas -->
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 hover:shadow-lg transition-all">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-600 mb-1">Publicaciones Activas</p>
                        <h4 class="text-3xl font-bold text-slate-900">{{ \App\Models\Publicacion::whereIn('estado', ['pendiente', 'publicada', 'postulaciones'])->count() }}</h4>
                        <p class="text-sm text-amber-600 mt-2 flex items-center">
                            <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                            </svg>
                            {{ \App\Models\Publicacion::where('estado', 'pendiente')->count() }} pendientes
                        </p>
                    </div>
                    <div class="w-14 h-14 bg-gradient-to-br from-amber-500 to-orange-600 rounded-xl flex items-center justify-center shadow-lg">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Servicios Completados -->
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 hover:shadow-lg transition-all">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-600 mb-1">Completados</p>
                        <h4 class="text-3xl font-bold text-slate-900">{{ \App\Models\Publicacion::where('estado', 'finalizada')->count() }}</h4>
                        <p class="text-sm text-blue-600 mt-2 flex items-center">
                            <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                            Exitosos
                        </p>
                    </div>
                    <div class="w-14 h-14 bg-gradient-to-br from-emerald-500 to-green-600 rounded-xl flex items-center justify-center shadow-lg">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Categorías -->
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 hover:shadow-lg transition-all">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-600 mb-1">Categorías</p>
                        <h4 class="text-3xl font-bold text-slate-900">{{ \App\Models\CategoriaServicio::where('activo', true)->count() }}</h4>
                        <p class="text-sm text-purple-600 mt-2 flex items-center">
                            <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M2 6a2 2 0 012-2h5l2 2h5a2 2 0 012 2v6a2 2 0 01-2 2H4a2 2 0 01-2-2V6z"/>
                            </svg>
                            Disponibles
                        </p>
                    </div>
                    <div class="w-14 h-14 bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl flex items-center justify-center shadow-lg">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                        </svg>
                    </div>
                </div>
            </div>

            

        </div>
    </div>

</div>
