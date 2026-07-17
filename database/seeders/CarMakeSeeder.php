<?php

namespace Database\Seeders;

use App\Models\CarMake;
use App\Models\CarModel;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CarMakeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $makes = [
            // Popular makes with models
            'Suzuki' => ['is_popular' => true, 'models' => ['Alto', 'Mehran', 'Cultus', 'WagonR', 'Swift', 'Ciaz', 'Vitara', 'Jimny', 'Bolan', 'Ravi', 'APV', 'Every', 'Kizashi', 'Liana', 'Margalla', 'Potohar', 'Khyber']],
            'Toyota' => ['is_popular' => true, 'models' => ['Corolla', 'Yaris', 'Camry', 'Prius', 'Aqua', 'Vitz', 'Passo', 'Land Cruiser', 'Hilux', 'Fortuner', 'Rush', 'RAV4', 'C-HR', 'Crown', 'Mark X', 'Premio', 'Allion', 'Axio', 'Fielder', 'Avanza', 'Alphard', 'Hiace', 'Coaster']],
            'Honda' => ['is_popular' => true, 'models' => ['Civic', 'City', 'Accord', 'BR-V', 'HR-V', 'CR-V', 'Vezel', 'Fit', 'Grace', 'Insight', 'Freed', 'N-Box', 'N-One', 'N-WGN', 'Life', 'Zest', 'Stream', 'Airwave', 'Partner']],
            'Hyundai' => ['is_popular' => true, 'models' => ['Elantra', 'Sonata', 'Tucson', 'Santa Fe', 'Ioniq', 'Kona', 'Venue', 'Accent', 'Porter', 'H-100', 'Grand Starex', 'Staria']],
            'KIA' => ['is_popular' => true, 'models' => ['Sportage', 'Sorento', 'Picanto', 'Stonic', 'Carnival', 'Cerato', 'Rio', 'Seltos', 'EV6', 'Niro']],
            'Daihatsu' => ['is_popular' => true, 'models' => ['Cuore', 'Mira', 'Move', 'Hijet', 'Terios', 'Boon', 'Cast', 'Tanto', 'Wake', 'Atrai', 'Copen', 'Rocky']],
            'Nissan' => ['is_popular' => true, 'models' => ['Sunny', 'Sentra', 'Altima', 'Maxima', 'Patrol', 'X-Trail', 'Juke', 'Kicks', 'Note', 'Dayz', 'Moco', 'Clipper', 'Caravan', 'Navara', 'Titan']],
            'Mitsubishi' => ['is_popular' => true, 'models' => ['Lancer', 'Pajero', 'Outlander', 'ASX', 'Mirage', 'Attrage', 'Eclipse Cross', 'Montero', 'L200', 'Delica', 'EK Wagon', 'EK X']],
            'Mercedes-Benz' => ['is_popular' => true, 'models' => ['C-Class', 'E-Class', 'S-Class', 'A-Class', 'B-Class', 'GLA', 'GLC', 'GLE', 'GLS', 'G-Class', 'AMG GT', 'CLA', 'CLS', 'Maybach', 'EQC', 'EQS']],
            'BMW' => ['is_popular' => true, 'models' => ['3 Series', '5 Series', '7 Series', '1 Series', '2 Series', 'X1', 'X3', 'X5', 'X6', 'X7', 'Z4', 'M3', 'M5', 'i3', 'i4', 'iX']],
            'Audi' => ['is_popular' => true, 'models' => ['A3', 'A4', 'A5', 'A6', 'A7', 'A8', 'Q2', 'Q3', 'Q5', 'Q7', 'Q8', 'TT', 'R8', 'e-tron', 'RS3', 'RS5', 'RS7']],
            // Other makes
            'Changan' => ['is_popular' => false, 'models' => ['Alsvin', 'Oshan X7', 'Karvaan', 'M8', 'M9']],
            'DFSK' => ['is_popular' => false, 'models' => ['Glory 580', 'Glory 580 Pro', 'Prince K07']],
            'MG' => ['is_popular' => false, 'models' => ['HS', 'ZS', 'ZS EV', 'GT', '3', '5', '6', 'RX5']],
            'Proton' => ['is_popular' => false, 'models' => ['Saga', 'X70', 'X50']],
            'FAW' => ['is_popular' => false, 'models' => ['V2', 'X-PV', 'Carrier']],
            'Haval' => ['is_popular' => false, 'models' => ['H6', 'Jolion', 'M6', 'H2', 'H9']],
            'Chery' => ['is_popular' => false, 'models' => ['Tiggo 4', 'Tiggo 8', 'Arrizo 5', 'Arrizo 6']],
            'Porsche' => ['is_popular' => false, 'models' => ['911', 'Cayenne', 'Panamera', 'Macan', 'Taycan', 'Boxster', 'Cayman']],
            'Lexus' => ['is_popular' => false, 'models' => ['RX', 'NX', 'LX', 'ES', 'LS', 'IS', 'GS', 'GX', 'UX', 'LC']],
            'Volkswagen' => ['is_popular' => false, 'models' => ['Polo', 'Golf', 'Passat', 'Jetta', 'Tiguan', 'Touareg', 'Arteon', 'ID.4', 'T-Roc', 'Atlas']],
            'Ford' => ['is_popular' => false, 'models' => ['Mustang', 'F-150', 'Ranger', 'Explorer', 'Escape', 'Edge', 'Bronco', 'Focus', 'Fiesta', 'EcoSport']],
            'Mazda' => ['is_popular' => false, 'models' => ['3', '6', 'CX-3', 'CX-5', 'CX-9', 'CX-30', 'MX-5', 'BT-50', 'Demio', 'Flair']],
            'Subaru' => ['is_popular' => false, 'models' => ['Impreza', 'Legacy', 'Outback', 'Forester', 'XV', 'WRX', 'BRZ', 'Crosstrek', 'Levorg']],
            'Isuzu' => ['is_popular' => false, 'models' => ['D-Max', 'MU-X', 'Trooper', 'Rodeo']],
            'Hino' => ['is_popular' => false, 'models' => ['300 Series', '500 Series', '700 Series']],
            'Jeep' => ['is_popular' => false, 'models' => ['Wrangler', 'Grand Cherokee', 'Cherokee', 'Compass', 'Renegade', 'Gladiator']],
            'Land Rover' => ['is_popular' => false, 'models' => ['Range Rover', 'Range Rover Sport', 'Range Rover Velar', 'Range Rover Evoque', 'Discovery', 'Discovery Sport', 'Defender']],
            'Peugeot' => ['is_popular' => false, 'models' => ['2008', '3008', '5008', '208', '308', '508', 'Partner']],
            'Renault' => ['is_popular' => false, 'models' => ['Duster', 'Captur', 'Megane', 'Clio', 'Kadjar', 'Koleos']],
            'Volvo' => ['is_popular' => false, 'models' => ['XC40', 'XC60', 'XC90', 'S60', 'S90', 'V60', 'V90']],
            'Jaguar' => ['is_popular' => false, 'models' => ['F-Pace', 'E-Pace', 'I-Pace', 'XE', 'XF', 'XJ', 'F-Type']],
            'Tesla' => ['is_popular' => false, 'models' => ['Model 3', 'Model S', 'Model X', 'Model Y', 'Cybertruck']],
            'BYD' => ['is_popular' => false, 'models' => ['Atto 3', 'Seal', 'Dolphin', 'Han', 'Tang']],
            'Other' => ['is_popular' => false, 'models' => ['Other']],
        ];

        foreach ($makes as $makeName => $makeData) {
            $make = CarMake::create([
                'name' => $makeName,
                'slug' => Str::slug($makeName),
                'is_popular' => $makeData['is_popular'],
            ]);

            foreach ($makeData['models'] as $modelName) {
                CarModel::create([
                    'make_id' => $make->id,
                    'name' => $modelName,
                    'slug' => Str::slug($modelName),
                ]);
            }
        }
    }
}
