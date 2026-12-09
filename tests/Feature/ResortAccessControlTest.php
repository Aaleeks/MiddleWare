<?php

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('public routes are accessible without authentication', function () {
    $this->get('/')->assertOk()->assertSee('Bienvenido al Resort Digital');
    $this->get('/login')->assertOk()->assertSee('Iniciar Sesión en el Resort');
    $this->get('/register')->assertOk()->assertSee('Registro de Huéspedes');
});

test('unauthenticated users are redirected to login on private routes', function () {
    $this->get('/panel')->assertRedirect('/login');
    $this->get('/casino')->assertRedirect('/login');
    $this->get('/admin')->assertRedirect('/login');
});

test('seeder creates admin, adult user, and minor user', function () {
    $this->seed(DatabaseSeeder::class);

    $admin = User::where('email', 'admin@resort.test')->first();
    $adult = User::where('email', 'adulto@resort.test')->first();
    $minor = User::where('email', 'menor@resort.test')->first();

    expect($admin)->not->toBeNull()
        ->and($admin->is_admin)->toBeTrue()
        ->and($admin->age)->toBeGreaterThanOrEqual(18);

    expect($adult)->not->toBeNull()
        ->and($adult->is_admin)->toBeFalse()
        ->and($adult->age)->toBeGreaterThanOrEqual(18);

    expect($minor)->not->toBeNull()
        ->and($minor->is_admin)->toBeFalse()
        ->and($minor->age)->toBeLessThan(18);
});

test('minor user can access panel but is redirected from casino and forbidden from admin', function () {
    $minor = User::factory()->create([
        'is_admin' => false,
        'age' => 16,
    ]);

    $this->actingAs($minor)->get('/panel')->assertOk()->assertSee('Habitación del Cliente');

    $this->actingAs($minor)
        ->get('/casino')
        ->assertRedirect('/panel')
        ->assertSessionHas('error', 'Acceso denegado: Debes ser mayor de edad');

    $this->actingAs($minor)->get('/admin')->assertForbidden();
});

test('adult non-admin user can access panel and casino but is forbidden from admin', function () {
    $adult = User::factory()->create([
        'is_admin' => false,
        'age' => 25,
    ]);

    $this->actingAs($adult)->get('/panel')->assertOk();
    $this->actingAs($adult)->get('/casino')->assertOk()->assertSee('Casino del Resort');
    $this->actingAs($adult)->get('/admin')->assertForbidden();
});

test('adult admin user can access panel, casino, and admin', function () {
    $admin = User::factory()->create([
        'is_admin' => true,
        'age' => 35,
    ]);

    $this->actingAs($admin)->get('/panel')->assertOk();
    $this->actingAs($admin)->get('/casino')->assertOk();
    $this->actingAs($admin)->get('/admin')->assertOk()->assertSee('Oficina de Dirección');
});
