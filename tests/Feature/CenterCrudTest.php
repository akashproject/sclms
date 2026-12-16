<?php

use App\Models\Center;
use App\Models\City;
use App\Models\Institute;
use App\Models\State;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->institute = Institute::create([
        'name' => 'Apex Learning',
        'subdomain' => 'apex',
    ]);

    Role::firstOrCreate(['name' => 'institute-admin']);

    $this->user = User::factory()->create([
        'institute_id' => $this->institute->id,
    ]);
    $this->user->assignRole('institute-admin');
});

test('institute admin can view centers list page', function () {
    $response = $this->actingAs($this->user)->get(route('institute-centers', ['institute' => 'apex']));

    $response->assertStatus(200);
});

test('institute admin can view add center form', function () {
    $response = $this->actingAs($this->user)->get(route('institute-add-center', ['institute' => 'apex']));

    $response->assertStatus(200);
});

test('institute admin can create a new center', function () {
    $response = $this->actingAs($this->user)->post(route('institute-create-center', ['institute' => 'apex']), [
        'name' => 'Downtown Branch',
        'code' => 'CTR-DT-01',
        'email' => 'downtown@apex.edu',
        'mobile' => '9876543210',
        'address' => '123 Main Street',
        'state' => 'New York',
        'city' => 'New York',
        'pincode' => '10001',
        'status' => 'active',
    ]);

    $response->assertRedirect(route('institute-centers', ['institute' => 'apex']));

    $this->assertDatabaseHas('centers', [
        'institute_id' => $this->institute->id,
        'name' => 'Downtown Branch',
        'code' => 'CTR-DT-01',
        'status' => 'active',
    ]);
});

test('institute admin can update a center', function () {
    $center = Center::create([
        'institute_id' => $this->institute->id,
        'name' => 'Old Center Name',
        'slug' => 'old-center-name',
        'code' => 'CTR-OLD',
        'status' => 'active',
    ]);

    $response = $this->actingAs($this->user)->put(route('institute-update-center', ['institute' => 'apex']), [
        'uuid' => $center->uuid,
        'name' => 'Updated Center Name',
        'code' => 'CTR-NEW',
        'email' => 'updated@apex.edu',
        'mobile' => '9876543210',
        'address' => '456 New Road',
        'state' => 'New York',
        'city' => 'Albany',
        'pincode' => '12207',
        'status' => 'active',
    ]);

    $response->assertRedirect(route('institute-centers', ['institute' => 'apex']));

    $this->assertDatabaseHas('centers', [
        'id' => $center->id,
        'name' => 'Updated Center Name',
        'code' => 'CTR-NEW',
    ]);
});

test('institute admin can soft delete and restore a center', function () {
    $center = Center::create([
        'institute_id' => $this->institute->id,
        'name' => 'Center to Delete',
        'slug' => 'center-to-delete',
        'code' => 'CTR-DEL',
        'status' => 'active',
    ]);

    // Delete
    $deleteResponse = $this->actingAs($this->user)->delete(route('institute-delete-center', ['institute' => 'apex']), [
        'uuid' => $center->uuid,
    ]);

    $deleteResponse->assertRedirect(route('institute-centers', ['institute' => 'apex']));
    $this->assertSoftDeleted('centers', ['id' => $center->id]);

    // View Trash
    $trashResponse = $this->actingAs($this->user)->get(route('institute-trash-centers', ['institute' => 'apex']));
    $trashResponse->assertStatus(200);

    // Restore
    $restoreResponse = $this->actingAs($this->user)->put(route('institute-restore-center', ['institute' => 'apex']), [
        'uuid' => $center->uuid,
    ]);

    $restoreResponse->assertRedirect(route('institute-trash-centers', ['institute' => 'apex']));
    $this->assertDatabaseHas('centers', [
        'id' => $center->id,
        'deleted_at' => null,
    ]);
});

test('institute admin can fetch cities by state id or name', function () {
    $state = State::create([
        'name' => 'Maharashtra',
        'status' => 1,
    ]);

    $city1 = City::create([
        'state_id' => $state->id,
        'name' => 'Mumbai',
        'status' => 1,
    ]);

    $city2 = City::create([
        'state_id' => $state->id,
        'name' => 'Pune',
        'status' => 1,
    ]);

    $response = $this->actingAs($this->user)->get(route('institute-get-cities', [
        'institute' => 'apex',
        'state_id' => $state->id,
    ]));

    $response->assertStatus(200)
        ->assertJsonCount(2)
        ->assertJsonFragment(['name' => 'Mumbai'])
        ->assertJsonFragment(['name' => 'Pune']);
});
