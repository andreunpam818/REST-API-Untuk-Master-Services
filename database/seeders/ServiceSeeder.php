<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $services = [
            ['name' => 'Desain Logo', 'description' => 'Pembuatan logo brand lengkap dengan revisi.', 'price' => 500000, 'duration_days' => 5],
            ['name' => 'Pembuatan Website', 'description' => 'Website company profile responsif.', 'price' => 3500000, 'duration_days' => 21],
            ['name' => 'Maintenance Website', 'description' => 'Perawatan dan update website bulanan.', 'price' => 750000, 'duration_days' => 3],
        ];

        foreach ($services as $service) {
            Service::updateOrCreate(
                ['name' => $service['name']],
                [...$service, 'status' => Service::STATUS_ACTIVE],
            );
        }
    }
}
