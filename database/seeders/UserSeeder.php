<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Administrateur',
            'email' => 'admin@maquis.test',
            'password' => 'admin1234',
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Gérant',
            'email' => 'gerant@maquis.test',
            'password' => 'gerant1234',
            'role' => 'gerant',
        ]);

        User::create([
            'name' => 'Employé',
            'email' => 'employe@maquis.test',
            'password' => 'employe1234',
            'role' => 'employe',
        ]);
    }
}
