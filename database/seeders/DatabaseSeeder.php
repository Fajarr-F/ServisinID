<?php

namespace Database\Seeders;

use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(['email' => 'admin@servisin.id'], [
            'name' => 'Admin ServisinID',
            'role' => 'admin',
            'phone' => '081200000000',
            'password' => Hash::make('password'),
        ]);

        User::updateOrCreate(['email' => 'teknisi@servisin.id'], [
            'name' => 'Teknisi Utama',
            'role' => 'teknisi',
            'phone' => '081200000001',
            'password' => Hash::make('password'),
        ]);

        $services = [
            ['name' => 'Service AC', 'category' => 'maintenance', 'estimated_price' => 150000, 'description' => 'Pembersihan dan pengecekan AC split/window.'],
            ['name' => 'Perbaikan Kulkas', 'category' => 'maintenance', 'estimated_price' => 200000, 'description' => 'Diagnosa dan perbaikan kulkas rumah tangga.'],
            ['name' => 'Instalasi CCTV', 'category' => 'instalasi', 'estimated_price' => 250000, 'description' => 'Instalasi kamera dan konfigurasi dasar.'],
            ['name' => 'Perbaikan Mesin Cuci', 'category' => 'maintenance', 'estimated_price' => 175000, 'description' => 'Pengecekan mesin cuci dan komponen.'],
            ['name' => 'Instalasi TV', 'category' => 'instalasi', 'estimated_price' => 150000, 'description' => 'Pemasangan dan penataan perangkat TV.'],
            ['name' => 'Instalasi Perangkat Kantor', 'category' => 'instalasi', 'estimated_price' => 300000, 'description' => 'Instalasi perangkat elektronik rumah/kantor.'],
        ];

        foreach ($services as $service) {
            Service::firstOrCreate(['name' => $service['name']], $service);
        }

        // Memanggil 20 data dummy orderan
        $this->call(ServiceOrderSeeder::class);
    }
}