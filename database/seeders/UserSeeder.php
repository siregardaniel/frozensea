<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrNew(['email' => 'admin@frozensea.id']);
        $admin->fill([
            'name' => 'Admin FrozenSea',
            'phone' => '081200001111',
            'password' => Hash::make('Admin123!'),
            'address' => 'Jl. Pelabuhan Perikanan No. 12, Jakarta Utara',
        ]);
        $admin->role = 'admin';
        $admin->save();

        $customer1 = User::firstOrNew(['email' => 'budi@example.com']);
        $customer1->fill([
            'name' => 'Budi Santoso',
            'phone' => '081234567890',
            'password' => Hash::make('Customer123!'),
            'address' => 'Jl. Melati Indah No. 45, Kebayoran Baru, Jakarta Selatan',
        ]);
        $customer1->role = 'customer';
        $customer1->save();

        $customer2 = User::firstOrNew(['email' => 'siti@example.com']);
        $customer2->fill([
            'name' => 'Siti Rahmawati',
            'phone' => '081398765432',
            'password' => Hash::make('Customer123!'),
            'address' => 'Jl. Diponegoro No. 88, Citarum, Bandung',
        ]);
        $customer2->role = 'customer';
        $customer2->save();
    }
}
