<?php

use App\Models\Institute;
use App\Models\User;
use App\Providers\AppServiceProvider;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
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

test('institute_id is set globally when request has institute subdomain', function () {
    $response = $this->actingAs($this->user)->get('http://apex.sclms.local/centers');

    $response->assertStatus(200);

    expect(app()->bound('institute_id'))->toBeTrue();
    expect(app('institute_id'))->toBe($this->institute->id);
    expect(config('app.institute_id'))->toBe($this->institute->id);
    expect(config('institute.id'))->toBe($this->institute->id);
    expect(app('current_institute')->id)->toBe($this->institute->id);
});

test('request macro instituteId returns the globally resolved institute id', function () {
    $request = Request::create('http://apex.sclms.local/centers');

    $provider = app()->make(AppServiceProvider::class, ['app' => app()]);
    $provider->configureGlobalInstitute($request);

    expect($request->instituteId())->toBe($this->institute->id);
    expect($request->institute()?->id)->toBe($this->institute->id);
});

test('institute_id is null when request does not have a subdomain', function () {
    $request = Request::create('http://sclms.local/');

    $provider = app()->make(AppServiceProvider::class, ['app' => app()]);
    $provider->configureGlobalInstitute($request);

    expect($request->attributes->get('institute_id'))->toBeNull();
});

test('institute_id is null when subdomain does not exist in institutes table', function () {
    $request = Request::create('http://unknown-institute.sclms.local/');

    $provider = app()->make(AppServiceProvider::class, ['app' => app()]);
    $provider->configureGlobalInstitute($request);

    expect($request->attributes->get('institute_id'))->toBeNull();
});
