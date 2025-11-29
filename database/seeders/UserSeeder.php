<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::truncate();

        User::create([
            'name' => 'Haidar',
            'email' => 'Haidar@nova-logistic-group.com',
            'password' => Hash::make('3hf3,Bk[KcF4'),
            'email_verified_at' => now(),
        ]);

        User::create([
            'name' => 'Koloud',
            'email' => 'Operation-1@nova-logistic-group.com',
            'password' => Hash::make('EKyh1fg&iW&n'),
            'email_verified_at' => now(),
        ]);
    }
}
