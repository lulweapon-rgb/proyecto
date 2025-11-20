<!-- Dashboard SuperAdmin - Oficios Bolivia -->
<div class="space-y-8">
    
    <!-- Gestión de Personal Administrativo -->
    <div>
        <div class="flex items-center mb-6">
            <div class="w-1 h-8 bg-gradient-to-b from-red-600 to-red-800 rounded-full mr-3"></div>
            <h4 class="text-xl font-bold text-slate-800">Gestión de Personal Administrativo</h4>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            
            <!-- Administradores -->
            <div class="group bg-white border-2 border-red-100 rounded-xl p-6 hover:border-red-300 hover:shadow-xl transition-all duration-300">
                <div class="flex items-center justify-between mb-4">
                    <h5 class="font-bold text-lg text-red-800">Administradores</h5>
                    <div class="w-14 h-14 bg-gradient-to-br from-red-500 to-red-600 rounded-xl flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                    </div>
                </div>
                
                <div class="mb-4">
                    <div class="flex items-baseline">
                        <span class="text-3xl font-bold text-red-900">{{ \App\Models\User::whereHas('roles', fn($q) => $q->where('nombre', 'administrador'))->count() }}</span>
                        <span class="ml-2 text-sm text-red-600">activos</span>
                    </div>
                </div>
                
                <div class="space-y-3">
                    <a href="{{ route('superadmin.administradores.index') }}" 
                       class="flex items-center justify-center w-full bg-gradient-to-r from-red-600 to-red-700 hover:from-red-700 hover:to-red-800 text-white py-3 px-4 rounded-lg text-sm font-semibold shadow-md hover:shadow-lg transition-all">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                        Ver Administradores
                    </a>
                    <a href="{{ route('superadmin.administradores.create') }}" 
                       class="flex items-center justify-center w-full bg-red-50 hover:bg-red-100 text-red-700 py-3 px-4 rounded-lg text-sm font-semibold border-2 border-red-200 hover:border-red-300 transition-all">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                        </svg>
                        Nuevo Administrador
                    </a>
                </div>
            </div>

            <!-- Gerentes -->
            <div class="group bg-white border-2 border-orange-100 rounded-xl p-6 hover:border-orange-300 hover:shadow-xl transition-all duration-300">
                <div class="flex items-center justify-between mb-4">
                    <h5 class="font-bold text-lg text-orange-800">Gerentes</h5>
                    <div class="w-14 h-14 bg-gradient-to-br from-orange-500 to-orange-600 rounded-xl flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                    </div>
                </div>
                
                <div class="mb-4">
                    <div class="flex items-baseline">
                        <span class="text-3xl font-bold text-orange-900">{{ \App\Models\User::whereHas('roles', fn($q) => $q->where('nombre', 'gerente'))->count() }}</span>
                        <span class="ml-2 text-sm text-orange-600">activos</span>
                    </div>
                </div>
                
                <div class="space-y-3">
                    <a href="{{ route('superadmin.gerentes.index') }}" 
                       class="flex items-center justify-center w-full bg-gradient-to-r from-orange-600 to-orange-700 hover:from-orange-700 hover:to-orange-800 text-white py-3 px-4 rounded-lg text-sm font-semibold shadow-md hover:shadow-lg transition-all">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                        Ver Gerentes
                    </a>
                    <a href="{{ route('superadmin.gerentes.create') }}" 
                       class="flex items-center justify-center w-full bg-orange-50 hover:bg-orange-100 text-orange-700 py-3 px-4 rounded-lg text-sm font-semibold border-2 border-orange-200 hover:border-orange-300 transition-all">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                        </svg>
                        Nuevo Gerente
                    </a>
                </div>
            </div>

            <!-- Soporte -->
            <div class="group bg-white border-2 border-purple-100 rounded-xl p-6 hover:border-purple-300 hover:shadow-xl transition-all duration-300">
                <div class="flex items-center justify-between mb-4">
                    <h5 class="font-bold text-lg text-purple-800">Soporte</h5>
                    <div class="w-14 h-14 bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"/>
                        </svg>
                    </div>
                </div>
                
                <div class="mb-4">
                    <div class="flex items-baseline">
                        <span class="text-3xl font-bold text-purple-900">{{ \App\Models\User::whereHas('roles', fn($q) => $q->where('nombre', 'soporte'))->count() }}</span>
                        <span class="ml-2 text-sm text-purple-600">activos</span>
                    </div>
                </div>
                
                <div class="space-y-3">
                    <a href="{{ route('superadmin.soportes.index') }}" 
                       class="flex items-center justify-center w-full bg-gradient-to-r from-purple-600 to-purple-700 hover:from-purple-700 hover:to-purple-800 text-white py-3 px-4 rounded-lg text-sm font-semibold shadow-md hover:shadow-lg transition-all">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                        Ver Soporte
                    </a>
                    <a href="{{ route('superadmin.soportes.create') }}" 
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

    <!-- Acceso Completo del Sistema -->
    <div>
        <div class="flex items-center mb-6">
            <div class="w-1 h-8 bg-gradient-to-b from-indigo-600 to-indigo-800 rounded-full mr-3"></div>
            <h4 class="text-xl font-bold text-slate-800">Acceso Completo del Sistema</h4>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            
            <!-- Gestión de Clientes -->
            <a href="{{ route('admin.clientes.index') }}" class="bg-white border-2 border-blue-100 rounded-xl p-6 hover:border-blue-300 hover:shadow-xl transition-all group">
                <div class="flex items-center">
                    <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center shadow-lg mr-4 group-hover:scale-110 transition-transform">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                    </div>
                    <div class="flex-1">
                        <h5 class="font-bold text-lg text-slate-900 mb-1">Clientes</h5>
                        <p class="text-sm text-slate-600">Gestionar usuarios clientes</p>
                        <div class="mt-2">
                            <span class="text-2xl font-bold text-blue-600">{{ \App\Models\User::whereHas('roles', fn($q) => $q->where('nombre', 'cliente'))->count() }}</span>
                            <span class="text-sm text-slate-500 ml-2">registrados</span>
                        </div>
                    </div>
                    <svg class="w-6 h-6 text-slate-400 group-hover:text-blue-600 group-hover:translate-x-1 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </div>
            </a>

            <!-- Gestión de Profesionales -->
            <a href="{{ route('admin.profesionales.index') }}" class="bg-white border-2 border-green-100 rounded-xl p-6 hover:border-green-300 hover:shadow-xl transition-all group">
                <div class="flex items-center">
                    <div class="w-16 h-16 bg-gradient-to-br from-green-500 to-green-600 rounded-xl flex items-center justify-center shadow-lg mr-4 group-hover:scale-110 transition-transform">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <div class="flex-1">
                        <h5 class="font-bold text-lg text-slate-900 mb-1">Profesionales</h5>
                        <p class="text-sm text-slate-600">Gestionar proveedores de servicios</p>
                        <div class="mt-2">
                            <span class="text-2xl font-bold text-green-600">{{ \App\Models\User::whereHas('roles', fn($q) => $q->where('nombre', 'profesional'))->count() }}</span>
                            <span class="text-sm text-slate-500 ml-2">activos</span>
                        </div>
                    </div>
                    <svg class="w-6 h-6 text-slate-400 group-hover:text-green-600 group-hover:translate-x-1 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </div>
            </a>

        </div>
    </div>

    <!-- Configuración y Control -->
    <div>
        <div class="flex items-center mb-6">
            <div class="w-1 h-8 bg-gradient-to-b from-slate-600 to-slate-800 rounded-full mr-3"></div>
            <h4 class="text-xl font-bold text-slate-800">Configuración y Control</h4>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            
            <!-- Gestión de Roles -->
            <a href="{{ route('superadmin.roles.index') }}" class="bg-white border-2 border-indigo-100 rounded-xl p-6 hover:border-indigo-300 hover:shadow-xl transition-all group">
                <div class="flex items-center">
                    <div class="w-16 h-16 bg-gradient-to-br from-indigo-500 to-indigo-600 rounded-xl flex items-center justify-center shadow-lg mr-4 group-hover:scale-110 transition-transform">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                        </svg>
                    </div>
                    <div class="flex-1">
                        <h5 class="font-bold text-lg text-slate-900 mb-1">Roles y Permisos</h5>
                        <p class="text-sm text-slate-600">Administrar roles del sistema</p>
                    </div>
                    <svg class="w-6 h-6 text-slate-400 group-hover:text-indigo-600 group-hover:translate-x-1 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </div>
            </a>

            <!-- Configuración del Sistema -->
            <a href="{{ route('superadmin.configuracion.index') }}" class="bg-white border-2 border-slate-200 rounded-xl p-6 hover:border-slate-400 hover:shadow-xl transition-all group">
                <div class="flex items-center">
                    <div class="w-16 h-16 bg-gradient-to-br from-slate-500 to-slate-600 rounded-xl flex items-center justify-center shadow-lg mr-4 group-hover:scale-110 transition-transform">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </div>
                    <div class="flex-1">
                        <h5 class="font-bold text-lg text-slate-900 mb-1">Configuración</h5>
                        <p class="text-sm text-slate-600">Parámetros del sistema</p>
                    </div>
                    <svg class="w-6 h-6 text-slate-400 group-hover:text-slate-600 group-hover:translate-x-1 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </div>
            </a>

        </div>
    </div>

    <!-- Estadísticas Rápidas -->
    <div>
        <div class="flex items-center mb-6">
            <div class="w-1 h-8 bg-gradient-to-b from-emerald-600 to-emerald-800 rounded-full mr-3"></div>
            <h4 class="text-xl font-bold text-slate-800">Vista General del Sistema</h4>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            
            <!-- Total Usuarios -->
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 hover:shadow-lg transition-all">
                <div class="flex items-center justify-between mb-3">
                    <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-blue-600 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                        </svg>
                    </div>
                </div>
                <p class="text-sm font-medium text-slate-600 mb-1">Total Usuarios</p>
                <h4 class="text-3xl font-bold text-slate-900">{{ \App\Models\User::count() }}</h4>
                <p class="text-sm text-green-600 mt-2">Sistema completo</p>
            </div>

            <!-- Publicaciones -->
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 hover:shadow-lg transition-all">
                <div class="flex items-center justify-between mb-3">
                    <div class="w-12 h-12 bg-gradient-to-br from-amber-500 to-orange-600 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                </div>
                <p class="text-sm font-medium text-slate-600 mb-1">Publicaciones</p>
                <h4 class="text-3xl font-bold text-slate-900">{{ \App\Models\Publicacion::count() }}</h4>
                <p class="text-sm text-amber-600 mt-2">
                    {{ \App\Models\Publicacion::where('estado', 'pendiente')->count() }} pendientes
                </p>
            </div>

            <!-- Categorías -->
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 hover:shadow-lg transition-all">
                <div class="flex items-center justify-between mb-3">
                    <div class="w-12 h-12 bg-gradient-to-br from-purple-500 to-purple-600 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                        </svg>
                    </div>
                </div>
                <p class="text-sm font-medium text-slate-600 mb-1">Categorías</p>
                <h4 class="text-3xl font-bold text-slate-900">{{ \App\Models\CategoriaServicio::count() }}</h4>
                <p class="text-sm text-purple-600 mt-2">Servicios activos</p>
            </div>

            <!-- Roles -->
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 hover:shadow-lg transition-all">
                <div class="flex items-center justify-between mb-3">
                    <div class="w-12 h-12 bg-gradient-to-br from-emerald-500 to-green-600 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                    </div>
                </div>
                <p class="text-sm font-medium text-slate-600 mb-1">Roles del Sistema</p>
                <h4 class="text-3xl font-bold text-slate-900">{{ \App\Models\Role::count() }}</h4>
                <p class="text-sm text-emerald-600 mt-2">Niveles de acceso</p>
            </div>

        </div>
    </div>

</div>
