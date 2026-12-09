<?php

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Rutas públicas (acceso libre)
Route::view('/', 'home')->name('home');
Route::view('/login', 'login')->name('login');
Route::view('/register', 'register')->name('register');

Route::post('/login', function (Request $request) {
    $credentials = $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required'],
    ]);

    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();

        return redirect()->intended('/panel');
    }

    return back()->withErrors([
        'email' => 'Las credenciales proporcionadas no coinciden con nuestros registros.',
    ])->onlyInput('email');
});

Route::post('/register', function (Request $request) {
    $validated = $request->validate([
        'name' => ['required', 'string', 'max:255'],
        'email' => ['required', 'email', 'max:255', 'unique:users,email'],
        'age' => ['required', 'integer', 'min:1'],
        'password' => ['required', 'string', 'min:6'],
    ]);

    $user = User::create([
        'name' => $validated['name'],
        'email' => $validated['email'],
        'age' => $validated['age'],
        'password' => $validated['password'],
        'is_admin' => false,
    ]);

    Auth::login($user);
    $request->session()->regenerate();

    return redirect('/panel');
});

Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect('/');
})->name('logout');

// Rutas privadas (protegidas por middlewares)
Route::middleware(['check.auth'])->group(function () {
    Route::view('/panel', 'panel-usuario')->name('panel');

    Route::middleware(['check.age'])->group(function () {
        Route::view('/casino', 'casino')->name('casino');
    });

    Route::middleware(['check.admin'])->group(function () {
        Route::view('/admin', 'panel-admin')->name('admin');
    });
});
