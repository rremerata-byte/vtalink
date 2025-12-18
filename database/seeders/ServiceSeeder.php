<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $services = [
            [
                'name' => 'Full Sublimation Printing',
                'description' => 'High-quality full-color sublimation printing for various materials',
                'price' => 150.00,
                'is_active' => true,
            ],
            [
                'name' => 'Photo Print',
                'description' => 'Professional photo printing services',
                'price' => 50.00,
                'is_active' => true,
            ],
            [
                'name' => 'Plaques',
                'description' => 'Custom plaques for awards and recognition',
                'price' => 200.00,
                'is_active' => true,
            ],
            [
                'name' => 'Stickers',
                'description' => 'Custom sticker printing in various sizes',
                'price' => 30.00,
                'is_active' => true,
            ],
            [
                'name' => 'Tarpaulin & Canvas',
                'description' => 'Large format printing for banners and canvases',
                'price' => 500.00,
                'is_active' => true,
            ],
        ];

        foreach ($services as $service) {
            Service::create($service);
        }
    }
}
