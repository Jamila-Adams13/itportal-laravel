<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UserSeeder extends Seeder
{
    
    public function run(): void
    {
        DB::table("users")->updateOrInsert(
            ["email"=> "jhamilton@faculty.uoe.edu.jm"],
            [
                "name"=> "Joshua Hamilton",
                "password"=> '$2y$10$QgiumrCyE/aj0BlXt7jpUemk8bzjZWEWvwYTDeyLliYgEKBbkOSJC',
                "email_verified_at"=> now(),
                "created_at"=>now(),
                "updated_at"=>now(),
            ]
        );
    }
}
