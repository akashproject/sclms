<?php

use App\Models\City;
use App\Models\State;
use Database\Seeders\IndiaStateCitySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('india state city seeder inserts all indian states with country_id IN and their cities', function () {
    $this->seed(IndiaStateCitySeeder::class);

    $states = State::all();

    expect($states)->toHaveCount(36);
    expect($states->every(fn (State $state) => $state->country_id === 'IN'))->toBeTrue();

    $totalCities = City::count();
    expect($totalCities)->toBeGreaterThan(4000);

    $stateWithCities = State::where('name', 'West Bengal')->with('cities')->first();
    expect($stateWithCities)->not->toBeNull();
    expect($stateWithCities->cities->count())->toBeGreaterThan(0);
    expect($stateWithCities->cities->first()->state_id)->toBe($stateWithCities->id);
});

test('india state city seeder is idempotent', function () {
    $this->seed(IndiaStateCitySeeder::class);
    $initialStatesCount = State::count();
    $initialCitiesCount = City::count();

    $this->seed(IndiaStateCitySeeder::class);

    expect(State::count())->toBe($initialStatesCount);
    expect(City::count())->toBe($initialCitiesCount);
});
