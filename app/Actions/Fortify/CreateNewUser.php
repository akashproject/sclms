<?php

namespace App\Actions\Fortify;

use App\Concerns\PasswordValidationRules;
use App\Concerns\ProfileValidationRules;
use App\Models\Institute;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Laravel\Fortify\Contracts\CreatesNewUsers;

class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules, ProfileValidationRules;

    /**
     * Validate and create a newly registered user.
     *
     * @param  array<string, string>  $input
     */
    public function create(array $input): User
    {
        Validator::make($input, [
            'institute_name' => ['required', 'string', 'max:255'],
            'mobile' => ['required', 'string', 'max:20', 'unique:users'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => $this->passwordRules(),
        ])->validate();

        return DB::transaction(function () use ($input) {
            $institute = Institute::create([
                'name' => $input['institute_name'],
                'subdomain' => Str::slug($input['institute_name']),
                'email' => $input['email'],
                'is_active' => true,
            ]);

            $user = User::create([
                'name' => $input['name'],
                'email' => $input['email'],
                'mobile' => $input['mobile'],
                'password' => $input['password'], // Hash::make is handled by User model or Fortify? Fortify usually hashes it here. Let's check User model or use Hash::make.
                'institute_id' => $institute->id,
            ]);

            // Hash password if not done by User model
            $user->password = Hash::make($input['password']);
            $user->save();

            setPermissionsTeamId($institute->id);
            $user->assignRole('institute-admin');

            return $user;
        });
    }
}
