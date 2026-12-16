<?php

use App\Models\Institute;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('authenticated superadmin can view institutes index page', function () {
    $user = User::factory()->create(['institute_id' => null]);

    $response = $this->actingAs($user)->get(route('admin-institutes'));

    $response->assertStatus(200);
    $response->assertViewIs('administrator.institutes.index');
});

test('can create a new institute with admin user', function () {
    $user = User::factory()->create(['institute_id' => null]);

    $response = $this->actingAs($user)->post(route('institute.store'), [
        'name' => 'Apex Learning Institute',
        'subdomain' => 'apex',
        'email' => 'contact@apex.edu',
        'phone' => '1234567890',
        'is_active' => true,
        'admin_name' => 'John Admin',
        'admin_mobile' => '9876543210',
        'admin_password' => 'password123',
    ]);

    $response->assertRedirect(route('admin-institutes'));
    $this->assertDatabaseHas('institutes', [
        'name' => 'Apex Learning Institute',
        'subdomain' => 'apex',
        'email' => 'contact@apex.edu',
    ]);
    $this->assertDatabaseHas('users', [
        'name' => 'John Admin',
        'mobile' => '9876543210',
    ]);
});

test('can update an existing institute', function () {
    $user = User::factory()->create(['institute_id' => null]);
    $institute = Institute::create([
        'name' => 'Old Name',
        'subdomain' => 'old-subdomain',
        'email' => 'old@email.com',
        'is_active' => true,
    ]);

    $response = $this->actingAs($user)->put(route('institute.update'), [
        'uuid' => $institute->uuid,
        'name' => 'Updated Name',
        'subdomain' => 'old-subdomain',
        'email' => 'updated@email.com',
        'is_active' => false,
        'admin_name' => 'Updated Admin',
        'admin_mobile' => '9998887776',
    ]);

    $response->assertRedirect();
    $this->assertDatabaseHas('institutes', [
        'uuid' => $institute->uuid,
        'name' => 'Updated Name',
        'email' => 'updated@email.com',
        'is_active' => false,
    ]);
});

test('can delete an institute', function () {
    $user = User::factory()->create(['institute_id' => null]);
    $institute = Institute::create([
        'name' => 'To Be Deleted',
        'is_active' => true,
    ]);

    $response = $this->actingAs($user)->delete(route('institute.delete'), [
        'uuid' => $institute->uuid,
    ]);

    $response->assertRedirect();
    $this->assertSoftDeleted('institutes', [
        'uuid' => $institute->uuid,
    ]);
});

