<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class EvacuationSiteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
{
    \App\Models\EvacuationSite::insert([
        [
            'name' => 'Posko Utama Gedung Serbaguna Meulaboh',
            'address' => 'Jl. Nasional, Johan Pahlawan, Aceh Barat',
            'latitude' => 4.1365,
            'longitude' => 96.1265,
            'capacity' => 250,
            'status' => 'Tersedia',
            'created_at' => now(), 'updated_at' => now(),
        ],
        [
            'name' => 'SMPN 1 Posko Pengungsian Darurat',
            'address' => 'Kec. Samatiga, Aceh Barat',
            'latitude' => 4.1980,
            'longitude' => 96.0520,
            'capacity' => 120,
            'status' => 'Tersedia',
            'created_at' => now(), 'updated_at' => now(),
        ],
        [
            'name' => 'GOR Pemuda (Posko Cadangan)',
            'address' => 'Kuta Padang, Aceh Barat',
            'latitude' => 4.1450,
            'longitude' => 96.1340,
            'capacity' => 150,
            'status' => 'Penuh',
            'created_at' => now(), 'updated_at' => now(),
        ],
    ]);
}
}
