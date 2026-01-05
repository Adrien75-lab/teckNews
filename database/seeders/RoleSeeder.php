<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        
        Role::create(['name' => 'admin', 'description' => 'Administrateur']);
        Role::create(['name' => 'author', 'description' => 'Auteur']);
        Role::create(['name' => 'visiteur', 'description' => 'Visiteur']);
    }
}
