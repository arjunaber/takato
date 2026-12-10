<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        if (User::where('role', 'owner')->exists()) {
            return;
        }

        $credentials = Validator::make([
            'name' => env('TAKATO_OWNER_NAME', 'Owner Takato'),
            'email' => env('TAKATO_OWNER_EMAIL'),
            'password' => env('TAKATO_OWNER_PASSWORD'),
        ], [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:12', 'max:72'],
        ])->validate();

        $credentials['password'] = Hash::make($credentials['password']);
        User::create($credentials + ['role' => 'owner']);
    }
}
