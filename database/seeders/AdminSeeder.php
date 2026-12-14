<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        Admin::updateOrCreate(
            ['email' => 'wann123'],
            [
                'nama' => 'Administrator',
                'password' => Hash::make('123wann'),
            ]
        );
    }
}