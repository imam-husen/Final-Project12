<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        \App\Models\User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => bcrypt('password123'),
        ]);

        \App\Models\User::create([
            'name' => 'User Test',
            'email' => 'user@example.com',
            'password' => bcrypt('password123'),
        ]);

        echo "✅ Berhasil membuat 2 user:\n";
        echo "   1. Email: admin@example.com | Password: password123\n";
        echo "   2. Email: user@example.com  | Password: password123\n";
    }
}
