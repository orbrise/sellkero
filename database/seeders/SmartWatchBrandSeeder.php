<?php

namespace Database\Seeders;

use App\Models\SmartWatchBrand;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class SmartWatchBrandSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $popularBrands = [
            'Airox',
            'Amazfit',
            'Apple',
            'Blaktron',
            'Boost',
            'Dany',
            'Fitbit',
            'Garmin',
            'Haylou',
            'Huawei',
            'Imilab',
            'Kieslect',
            'Mibro',
            'Noise',
            'Realme',
            'Samsung',
            'Xiaomi',
            'Zeblaze',
        ];

        $otherBrands = [
            'Blackview',
            'Colmi',
            'Cubot',
            'Fire-Boltt',
            'Fossil',
            'G-Tab',
            'Havit',
            'Honor',
            'Hoco',
            'Itel',
            'Joyroom',
            'Kospet',
            'Lenovo',
            'Mibro Lite',
            'Michael Kors',
            'Minix',
            'Mobvoi',
            'Oraimo',
            'Poco',
            'Porodo',
            'Ronin',
            'Skagen',
            'Smart Berry',
            'Suunto',
            'T500',
            'TicWatch',
            'Yolo',
            'Zero',
            'Other',
        ];

        foreach ($popularBrands as $brand) {
            SmartWatchBrand::create([
                'name' => $brand,
                'slug' => Str::slug($brand),
                'is_popular' => true,
            ]);
        }

        foreach ($otherBrands as $brand) {
            SmartWatchBrand::create([
                'name' => $brand,
                'slug' => Str::slug($brand),
                'is_popular' => false,
            ]);
        }
    }
}
