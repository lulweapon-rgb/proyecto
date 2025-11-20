<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\ClienteController;
use App\Http\Controllers\Admin\ProfesionalController;
use App\Http\Controllers\Admin\SoporteController;
use App\Http\Controllers\WelcomeController;
use App\Http\Controllers\ProfesionalesController;


/*Route::get('/', function () {
    return view('welcome');
});*/   
Route::get('/', [WelcomeController::class, 'welcome'])->name('welcome');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/welcome', function () {
        $user = auth()->user();
        $primaryRole = $user->getPrimaryRole();
        
        // Redirigir según el rol principal
        if ($user->isSuperAdmin()) {
            return view('dashboard');
        } elseif ($user->isAdmin()) {
            return view('dashboard');
        } elseif ($user->isGerente()) {
            return view('dashboard');
        } elseif ($user->isSoporte()) {
            return view('dashboard');
        } elseif ($user->isProfesional()) {
            return view('dashboard');
        } else {
            return view('dashboard');
        }
    })->name('dashboard');

    // Perfil
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    //Route::get('/profesionales/{id}', [ProfesionalesController::class, 'show'])->name('profesionales.show');
    // En routes/web.php
    Route::get('/profesionales/{profesional}', [ProfesionalesController::class, 'show'])->name('profesionales.show');


});

// ========== RUTAS SUPERADMIN ==========
Route::middleware(['auth', 'role:superadmin'])->prefix('superadmin')->name('superadmin.')->group(function () {
    
    // Gestión de Administradores
    Route::get('/administradores', function () {
        return view('superadmin.administradores.index');
    })->name('administradores.index');
    
    Route::get('/administradores/create', function () {
        return view('superadmin.administradores.create');
    })->name('administradores.create');
    
    Route::get('/administradores/{id}', function ($id) {
        return view('superadmin.administradores.show', compact('id'));
    })->name('administradores.show');
    
    Route::get('/administradores/{id}/edit', function ($id) {
        return view('superadmin.administradores.edit', compact('id'));
    })->name('administradores.edit');
    
    // Gestión de Gerentes
    Route::get('/gerentes', function () {
        return view('superadmin.gerentes.index');
    })->name('gerentes.index');
    
    Route::get('/gerentes/create', function () {
        return view('superadmin.gerentes.create');
    })->name('gerentes.create');
    
    // Gestión de Soporte
    Route::get('/soportes', function () {
        return view('superadmin.soportes.index');
    })->name('soportes.index');
    
    Route::get('/soportes/create', function () {
        return view('superadmin.soportes.create');
    })->name('soportes.create');
    
    // Gestión de Roles
    Route::get('/roles', function () {
        return view('superadmin.roles.index');
    })->name('roles.index');
    
    // Configuración del Sistema
    Route::get('/configuracion', function () {
        return view('superadmin.configuracion.index');
    })->name('configuracion.index');
});

// ========== RUTAS ADMINISTRADOR ==========
Route::middleware(['auth', 'role:administrador,superadmin'])->prefix('admin')->name('admin.')->group(function () {
    // Clientes
    Route::resource('clientes', \App\Http\Controllers\Admin\ClienteController::class);
    Route::patch('clientes/{cliente}/activar', [ClienteController::class, 'activar'])->name('clientes.activar');

    // Dashboard
    Route::get('/dashboard', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])
        ->name('dashboard.index');
    // Usuarios
    Route::resource('usuarios', \App\Http\Controllers\Admin\UsuarioController::class);

    // Categorías
    Route::resource('categorias', \App\Http\Controllers\Admin\CategoriaController::class);
    // Gestión de Clientes
    /*Route::get('/clientes', function () {
        return view('admin.clientes.index');
    })->name('clientes.index');
    
    Route::get('/clientes/create', function () {
        return view('admin.clientes.create');
    })->name('clientes.create');
    */
    // Gestión de Profesionales
    Route::resource('profesionales', ProfesionalController::class);

    Route::resource('soportes', SoporteController::class);
    Route::patch('soportes/{soporte}/activar', [SoporteController::class, 'activar'])->name('soportes.activar');
    
    
});

// ========== RUTAS GERENTE ==========
Route::middleware(['auth', 'role:gerente,administrador,superadmin'])->prefix('gerente')->name('gerente.')->group(function () {
    // Dashboard
        Route::get('/dashboard', [\App\Http\Controllers\Gerente\DashboardController::class, 'index'])
            ->name('dashboard.index');
    // Reportes
    Route::get('/reportes', [\App\Http\Controllers\Gerente\ReporteController::class, 'index'])
        ->name('reportes.index');
    Route::post('/reportes/exportar', [\App\Http\Controllers\Gerente\ReporteController::class, 'exportar'])
        ->name('reportes.exportar');
    
    // Estadísticas
    Route::get('/estadisticas', [\App\Http\Controllers\Gerente\EstadisticaController::class, 'index'])
        ->name('estadisticas.index');
    // CRUD Usuarios
    Route::resource('usuarios', \App\Http\Controllers\Gerente\UsuarioController::class);

});

// ========== RUTAS SOPORTE ==========
Route::middleware(['auth', 'role:soporte,gerente,administrador,superadmin'])->prefix('soporte')->name('soporte.')->group(function () {
    
    // Solicitudes
    Route::get('/solicitudes', [\App\Http\Controllers\Soporte\SolicitudController::class, 'index'])
        ->name('solicitudes.index');
    
    Route::get('/solicitudes/{id}', [\App\Http\Controllers\Soporte\SolicitudController::class, 'show'])
        ->name('solicitudes.show');
    
    Route::delete('/solicitudes/{id}', [\App\Http\Controllers\Soporte\SolicitudController::class, 'destroy'])
        ->name('solicitudes.destroy');
    
    Route::post('/solicitudes/{id}/cambiar-estado', [\App\Http\Controllers\Soporte\SolicitudController::class, 'cambiarEstado'])
        ->name('solicitudes.cambiarEstado');
});


// ========== RUTAS PROFESIONAL ==========
Route::middleware(['auth', 'role:profesional'])->prefix('profesional')->name('profesional.')->group(function () {
    
    // Publicaciones disponibles
    Route::get('/publicaciones', [\App\Http\Controllers\Profesional\PublicacionController::class, 'index'])
        ->name('publicaciones.index');
    Route::get('/publicaciones/{id}', [\App\Http\Controllers\Profesional\PublicacionController::class, 'show'])
        ->name('publicaciones.show');
    
    // Postulaciones
    Route::get('/postulaciones', [\App\Http\Controllers\Profesional\PostulacionController::class, 'index'])
        ->name('postulaciones.index');
    Route::post('/postulaciones', [\App\Http\Controllers\Profesional\PostulacionController::class, 'store'])
        ->name('postulaciones.store');
    Route::delete('/postulaciones/{id}', [\App\Http\Controllers\Profesional\PostulacionController::class, 'destroy'])
        ->name('postulaciones.destroy');
    
    // Trabajos
    Route::get('/trabajos', [\App\Http\Controllers\Profesional\TrabajoController::class, 'index'])
        ->name('trabajos.index');
    Route::get('/trabajos/{id}', [\App\Http\Controllers\Profesional\TrabajoController::class, 'show'])
        ->name('trabajos.show');
    Route::post('/trabajos/{id}/iniciar', [\App\Http\Controllers\Profesional\TrabajoController::class, 'iniciar'])
        ->name('trabajos.iniciar');
    Route::post('/trabajos/{id}/finalizar', [\App\Http\Controllers\Profesional\TrabajoController::class, 'finalizar'])
        ->name('trabajos.finalizar');
    
    // Perfil
    Route::get('/perfil/editar', [\App\Http\Controllers\Profesional\PerfilController::class, 'edit'])
        ->name('perfil.edit');
    Route::put('/perfil', [\App\Http\Controllers\Profesional\PerfilController::class, 'update'])
        ->name('perfil.update');
});

// ========== RUTAS CLIENTE ==========
Route::middleware(['auth', 'role:cliente'])->prefix('cliente')->name('cliente.')->group(function () {
    // Solicitudes - Resource Controller
    Route::resource('solicitudes', \App\Http\Controllers\Cliente\SolicitudController::class);
    
    // Mis solicitudes
    Route::get('/solicitudes', function () {
        $solicitudes = \App\Models\Publicacion::where('cliente_id', auth()->id())
            ->with('categoriaServicio')
            ->latest()
            ->paginate(10);
        return view('cliente.solicitudes.index', compact('solicitudes'));
    })->name('solicitudes.index');
    
    // Crear solicitud
    Route::get('/solicitudes/crear', function () {
        $categorias = \App\Models\CategoriaServicio::where('activo', true)->orderBy('nombre')->get();
        return view('cliente.solicitudes.create', compact('categorias'));
    })->name('solicitudes.create');
    
    // Ver solicitud
    Route::get('/solicitudes/{id}', function ($id) {
        $solicitud = \App\Models\Publicacion::where('cliente_id', auth()->id())
            ->findOrFail($id);
        return view('cliente.solicitudes.show', compact('solicitud'));
    })->name('solicitudes.show');
    // Gestión de Postulaciones
    Route::post('/solicitudes/{solicitud}/postulaciones/{postulacion}/aceptar', 
        [\App\Http\Controllers\Cliente\SolicitudController::class, 'aceptarPostulacion'])
        ->name('solicitudes.postulaciones.aceptar');
    
    Route::post('/solicitudes/{solicitud}/postulaciones/{postulacion}/rechazar', 
        [\App\Http\Controllers\Cliente\SolicitudController::class, 'rechazarPostulacion'])
        ->name('solicitudes.postulaciones.rechazar');
    

   
});


// SUPER ADMIN
Route::middleware(['auth', 'role:superadmin'])->prefix('superadmin')->name('superadmin.')->group(function () {
    
    
    Route::resource('administradores', App\Http\Controllers\Superadmin\AdministradorController::class);
    
    // Gestión de Gerentes
    Route::resource('gerentes', App\Http\Controllers\Superadmin\GerenteController::class);
    
    // Gestión de Soportes
    Route::resource('soportes', App\Http\Controllers\Superadmin\SoporteController::class);

});



require __DIR__.'/auth.php';
