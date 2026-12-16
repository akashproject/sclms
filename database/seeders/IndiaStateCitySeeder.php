<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\State;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class IndiaStateCitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $dataPath = database_path('data/india_states_cities.json');
        $countryId = 'IN';

        if (File::exists($dataPath)) {
            $statesData = json_decode(File::get($dataPath), true);
        } else {
            $statesPath = base_path('node_modules/country-state-city/lib/assets/state.json');
            $citiesPath = base_path('node_modules/country-state-city/lib/assets/city.json');

            if (! File::exists($statesPath) || ! File::exists($citiesPath)) {
                $this->command->error('State and city data files not found.');

                return;
            }

            $rawStates = json_decode(File::get($statesPath), true);
            $rawCities = json_decode(File::get($citiesPath), true);

            $indiaStates = collect($rawStates)->where('countryCode', 'IN');
            $citiesByState = collect($rawCities)
                ->filter(fn ($c) => ($c['countryCode'] ?? ($c[1] ?? '')) === 'IN')
                ->groupBy(fn ($c) => $c['stateCode'] ?? ($c[2] ?? ''));

            $statesData = [];
            foreach ($indiaStates as $s) {
                $iso = $s['isoCode'];
                $citiesList = [];
                if (isset($citiesByState[$iso])) {
                    foreach ($citiesByState[$iso] as $c) {
                        $citiesList[] = $c['name'] ?? ($c[0] ?? '');
                    }
                }
                $statesData[] = [
                    'name' => $s['name'],
                    'isoCode' => $iso,
                    'cities' => $citiesList,
                ];
            }
        }

        $this->command->info('Inserting Indian states and cities with country_id = IN...');

        DB::transaction(function () use ($statesData, $countryId) {
            $now = now();

            foreach ($statesData as $stateItem) {
                $state = State::firstOrCreate(
                    [
                        'name' => $stateItem['name'],
                        'country_id' => $countryId,
                    ],
                    [
                        'status' => 1,
                    ]
                );

                $existingCities = City::where('state_id', $state->id)
                    ->pluck('name')
                    ->flip()
                    ->all();

                $cityInserts = [];
                foreach ($stateItem['cities'] as $cityName) {
                    if (empty($cityName) || isset($existingCities[$cityName])) {
                        continue;
                    }

                    $cityInserts[] = [
                        'state_id' => $state->id,
                        'name' => $cityName,
                        'status' => 1,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];
                }

                if (! empty($cityInserts)) {
                    foreach (array_chunk($cityInserts, 500) as $chunk) {
                        City::insert($chunk);
                    }
                }
            }
        });

        $this->command->info('Done! Total States (IN): '.State::where('country_id', $countryId)->count().', Total Cities: '.City::count());
    }
}
