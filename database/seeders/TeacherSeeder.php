<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class TeacherSeeder extends Seeder
{
    public function run(): void
    {
        if (! DB::table('users')->where('email', 'guru@gmail.com')->exists()) {
            DB::table('users')->insert([
                'name' => 'Guru Bahasa Inggris',
                'email' => 'guru@gmail.com',
                'password' => Hash::make('guru12345'),
                'role' => 'teacher',
                'email_verified_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
