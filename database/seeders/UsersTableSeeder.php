<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UsersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        User::create([
            'name' => 'admin',
            'uuid' => \Illuminate\Support\Str::uuid(),
            'email' => 'admin@gcode.com',
            'department_id' => NULL,
            'role' => 'superadmin',
            'password' => Hash::make('admin@123')
        ]);
    }
}
