<?php

use App\Models\User;
use Spatie\Permission\Models\Role;

test('login page can be rendered', function () {
    $response = $this->get('/login');

    $response->assertStatus(200);
});

test('error returned when mobile number does not exist', function () {
    $response = $this->post(route('login.otp.send'), [
        'mobile' => '9999999999',
    ]);

    $response->assertSessionHasErrors(['mobile']);
});

test('otp can be sent to existing mobile number', function () {
    $user = User::factory()->create([
        'mobile' => '9876543210',
    ]);

    $response = $this->post(route('login.otp.send'), [
        'mobile' => '9876543210',
    ]);

    $response->assertSessionHas('otp_code');
    $response->assertSessionHas('otp_mobile', '9876543210');
});

test('user can authenticate using valid otp', function () {
    $mobile = '9876543210';
    $user = User::factory()->create([
        'mobile' => $mobile,
    ]);

    $this->post(route('login.otp.send'), [
        'mobile' => $mobile,
    ]);

    $otp = session('otp_code');

    $response = $this->post(route('login.otp.verify'), [
        'mobile' => $mobile,
        'otp' => $otp,
    ]);

    $this->assertAuthenticatedAs($user);
    $response->assertRedirect(route('website'));
});

test('super-admin redirects to admin-dashboard after otp verification', function () {
    Role::firstOrCreate(['name' => 'super-admin']);

    $mobile = '9876543211';
    $user = User::factory()->create([
        'mobile' => $mobile,
    ]);
    $user->assignRole('super-admin');

    $this->post(route('login.otp.send'), [
        'mobile' => $mobile,
    ]);

    $otp = session('otp_code');

    $response = $this->post(route('login.otp.verify'), [
        'mobile' => $mobile,
        'otp' => $otp,
    ]);

    $this->assertAuthenticatedAs($user);
    $response->assertRedirect(route('admin-dashboard'));
});

test('institute-admin redirects to institute-dashboard after otp verification', function () {
    Role::firstOrCreate(['name' => 'institute-admin']);

    $mobile = '9876543212';
    $user = User::factory()->create([
        'mobile' => $mobile,
    ]);
    $user->assignRole('institute-admin');

    $this->post(route('login.otp.send'), [
        'mobile' => $mobile,
    ]);

    $otp = session('otp_code');

    $response = $this->post(route('login.otp.verify'), [
        'mobile' => $mobile,
        'otp' => $otp,
    ]);

    $this->assertAuthenticatedAs($user);
    $response->assertRedirect(route('institute-dashboard', ['institute' => 'default']));
});
