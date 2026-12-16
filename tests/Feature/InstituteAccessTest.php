<?php

use App\Models\Institute;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

test('user can access their assigned institute dashboard', function () {
    $institute = Institute::create([
        'name' => 'My School',
        'subdomain' => 'my-school',
    ]);

    $user = User::factory()->create([
        'institute_id' => $institute->id,
    ]);

    $response = $this->actingAs($user)->get(route('institute-dashboard', ['institute' => $institute->subdomain]));

    $response->assertStatus(200);
});

test('user cannot access another institute dashboard and receives invalid access error', function () {
    $institute1 = Institute::create([
        'name' => 'School One',
        'subdomain' => 'school-one',
    ]);

    $institute2 = Institute::create([
        'name' => 'School Two',
        'subdomain' => 'school-two',
    ]);

    $user = User::factory()->create([
        'institute_id' => $institute1->id,
    ]);

    $response = $this->actingAs($user)->get(route('institute-dashboard', ['institute' => $institute2->subdomain]));

    $response->assertStatus(403);
    $response->assertSee('Invalid access.');
});

test('super admin can access any institute dashboard', function () {
    Role::firstOrCreate(['name' => 'super-admin']);

    $institute = Institute::create([
        'name' => 'Any School',
        'subdomain' => 'any-school',
    ]);

    $admin = User::factory()->create([
        'institute_id' => null,
    ]);
    $admin->assignRole('super-admin');

    $response = $this->actingAs($admin)->get(route('institute-dashboard', ['institute' => $institute->subdomain]));

    $response->assertStatus(200);
});

test('admin can access any institute dashboard', function () {
    Role::firstOrCreate(['name' => 'admin']);

    $institute = Institute::create([
        'name' => 'Another School',
        'subdomain' => 'another-school',
    ]);

    $admin = User::factory()->create([
        'institute_id' => null,
    ]);
    $admin->assignRole('admin');

    $response = $this->actingAs($admin)->get(route('institute-dashboard', ['institute' => $institute->subdomain]));

    $response->assertStatus(200);
});

test('super-admin and admin can access institute portal centers', function () {
    Role::firstOrCreate(['name' => 'super-admin']);
    Role::firstOrCreate(['name' => 'admin']);

    $institute = Institute::create([
        'name' => 'Portal Institute',
        'subdomain' => 'portal-inst',
    ]);

    $superAdmin = User::factory()->create(['institute_id' => null]);
    $superAdmin->assignRole('super-admin');

    $admin = User::factory()->create(['institute_id' => null]);
    $admin->assignRole('admin');

    $this->actingAs($superAdmin)
        ->get(route('institute-centers', ['institute' => $institute->subdomain]))
        ->assertStatus(200);

    $this->actingAs($admin)
        ->get(route('institute-centers', ['institute' => $institute->subdomain]))
        ->assertStatus(200);
});
