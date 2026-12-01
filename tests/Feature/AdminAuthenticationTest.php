<?php

use App\Models\Admin;

it('shows the admin login form', function () {
    $this->get('/admin/login')->assertOk()->assertSee('Вход в панель');
});

it('redirects guests from the dashboard to the admin login form', function () {
    $this->get('/admin/')->assertRedirect(route('admin.login'));
});

it('allows an admin to sign in and see the dashboard', function () {
    $admin = Admin::factory()->create([
        'email' => 'admin-test@example.com',
        'password' => 'secret-password',
    ]);

    $this->post(route('admin.login.submit'), [
        'email' => 'admin-test@example.com',
        'password' => 'secret-password',
    ])->assertRedirect(route('admin.dashboard'));

    $this->assertAuthenticatedAs($admin, 'admin');
    $this->get('/admin/')->assertOk()->assertSee('Панель администратора');
});

it('rejects invalid admin credentials', function () {
    $this->from('/admin/login')->post(route('admin.login.submit'), [
        'email' => 'admin-test@example.com',
        'password' => 'wrong-password',
    ])->assertRedirect('/admin/login')->assertSessionHasErrors('email');
});

it('logs an admin out', function () {
    $admin = Admin::factory()->create();
    $this->actingAs($admin, 'admin');

    $this->post(route('admin.logout'))->assertRedirect(route('admin.login'));
    $this->assertGuest('admin');
});
