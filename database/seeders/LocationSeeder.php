<?php

namespace Database\Seeders;

use App\Models\Location;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class LocationSeeder extends Seeder
{
    public function run(): void
    {
        $cities = [
            'Lahore' => ['DHA Phase 1', 'DHA Phase 5', 'DHA Phase 6', 'Gulberg', 'Model Town', 'Johar Town', 'Bahria Town', 'Garden Town', 'Cantt', 'Wapda Town', 'Valencia', 'Askari'],
            'Karachi' => ['DHA', 'Clifton', 'Gulshan-e-Iqbal', 'North Nazimabad', 'Saddar', 'Korangi', 'Malir', 'Gulistan-e-Jauhar', 'PECHS', 'Nazimabad'],
            'Islamabad' => ['F-6', 'F-7', 'F-8', 'F-10', 'G-9', 'G-10', 'G-11', 'E-11', 'DHA', 'Bahria Town'],
            'Rawalpindi' => ['Saddar', 'Commercial Market', 'Bahria Town', 'DHA', 'Satellite Town', 'Gulzar-e-Quaid', 'Westridge'],
            'Faisalabad' => ['D Ground', 'Gulberg', 'Peoples Colony', 'Madina Town', 'Jinnah Colony', 'Canal Road'],
            'Multan' => ['Cantt', 'Gulgasht Colony', 'Bosan Road', 'Shah Rukn-e-Alam', 'Shalimar Colony'],
            'Peshawar' => ['Hayatabad', 'University Town', 'Saddar', 'Cantt', 'Ring Road'],
            'Quetta' => ['Cantt', 'Satellite Town', 'Jinnah Town', 'Brewery Road'],
            'Sialkot' => ['Cantt', 'Shahab Pura', 'Model Town', 'Defence Road'],
            'Gujranwala' => ['Satellite Town', 'Model Town', 'Peoples Colony', 'Trust Plaza'],
        ];

        foreach ($cities as $city => $areas) {
            $cityModel = Location::create([
                'name' => $city,
                'slug' => Str::slug($city),
                'is_active' => true,
            ]);

            foreach ($areas as $area) {
                Location::create([
                    'name' => $area,
                    'slug' => Str::slug($city . '-' . $area),
                    'parent_id' => $cityModel->id,
                    'is_active' => true,
                ]);
            }
        }
    }
}
