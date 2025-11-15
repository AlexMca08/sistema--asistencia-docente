<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

// Login simple
Route::get('/simple-login', function () {
    return view('simple-login');
})->name('simple-login');

Route::post('/simple-login', function () {
    $credentials = request()->validate([
        'email' => 'required|email',
        'password' => 'required'
    ]);
    
    // Debug: verificar usuario
    $user = App\Models\User::where('email', $credentials['email'])->first();
    

    
    if (Auth::attempt($credentials, request()->boolean('remember'))) {
        request()->session()->regenerate();
        return redirect()->route('dashboard');
    }
    
    return back()->withErrors([
        'email' => 'Las credenciales no coinciden con nuestros registros.',
    ]);
})->name('login.post');

// Redirigir raíz al dashboard si está autenticado, sino al login
Route::get('/', function () {
    return auth()->check() ? redirect()->route('dashboard') : redirect()->route('simple-login');
});

// Rutas protegidas por autenticación (removido 'verified' middleware)
Route::middleware(['auth'])->group(function () {
    
    // Dashboard principal
    Route::view('/dashboard', 'simple-dashboard')->name('dashboard');
    
    // Gestión de docentes (solo admin y coordinador)
    Route::view('/docentes', 'docentes')
        ->name('docentes');
    
    // Gestión de horarios (solo admin y coordinador)
    Route::view('/horarios', 'horarios')
        ->name('horarios');
    
    // Registro de asistencia (todos los roles autenticados)
    Route::view('/asistencia', 'asistencia')->name('asistencia');
    
    // Reportes de asistencia (todos los roles autenticados)
    Route::view('/reportes', 'reportes')
        ->name('reportes');
    
    // Perfil de usuario
    Route::view('/profile', 'profile')->name('profile');
    
    // Logout
    Route::post('/logout', function () {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        return redirect('/login');
    })->name('logout');
});

require __DIR__.'/auth.php';
