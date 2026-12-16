<?php

use App\Models\Institute;
use App\Models\User;
use Spatie\Permission\Models\Role;

test('user model has assignRole method', function () {
    $user = new User;

    expect(method_exists($user, 'assignRole'))->toBeTrue();
});

test('user model can be assigned a role', function () {
    $institute = Institute::create(['name' => 'Test Institute']);
    setPermissionsTeamId($institute->id);

    $role = Role::create(['name' => 'admin', 'institute_id' => $institute->id]);
    $user = User::factory()->create(['institute_id' => $institute->id]);

    $user->assignRole($role);

    expect($user->hasRole('admin'))->toBeTrue();
});
