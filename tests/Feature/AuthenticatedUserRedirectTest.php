<?php

use App\Models\Institute;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

test('guest can view login page', function () {
    $response = $this->get(route('login'));

    $response->assertStatus(200);
});

test('institute admin visiting login is redirected to institute dashboard', function () {
    $institute = Institute::create([
        'name' => 'ICA Edu Skills',
        'subdomain' => 'icaeduskillls',
    ]);

    Role::firstOrCreate(['name' => 'institute-admin']);

    $user = User::factory()->create([
        'institute_id' => $institute->id,
    ]);
    $user->assignRole('institute-admin');

    $response = $this->actingAs($user)->get(route('login'));

    $response->assertRedirect(route('institute-dashboard', ['institute' => 'icaeduskillls']));
});

test('super admin visiting login is redirected to super admin dashboard', function () {
    Role::firstOrCreate(['name' => 'super-admin']);

    $admin = User::factory()->create([
        'institute_id' => null,
    ]);
    $admin->assignRole('super-admin');

    $response = $this->actingAs($admin)->get(route('login'));

    $response->assertRedirect(route('admin-dashboard'));
});
