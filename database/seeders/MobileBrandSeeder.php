<?php

namespace Database\Seeders;

use App\Models\MobileBrand;
use App\Models\MobileModel;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class MobileBrandSeeder extends Seeder
{
    public function run(): void
    {
        $brands = [
            'Samsung Mobile' => [
                'Galaxy S24 Ultra', 'Galaxy S24+', 'Galaxy S24', 'Galaxy S23 Ultra', 'Galaxy S23+', 'Galaxy S23',
                'Galaxy Z Fold 5', 'Galaxy Z Flip 5', 'Galaxy Z Fold 4', 'Galaxy Z Flip 4',
                'Galaxy A54', 'Galaxy A34', 'Galaxy A24', 'Galaxy A14', 'Galaxy A04',
                'Galaxy M54', 'Galaxy M34', 'Galaxy M14',
                'Galaxy Note 20 Ultra', 'Galaxy Note 20', 'Galaxy Note 10+',
            ],
            'Apple iPhone' => [
                'iPhone 15 Pro Max', 'iPhone 15 Pro', 'iPhone 15 Plus', 'iPhone 15',
                'iPhone 14 Pro Max', 'iPhone 14 Pro', 'iPhone 14 Plus', 'iPhone 14',
                'iPhone 13 Pro Max', 'iPhone 13 Pro', 'iPhone 13', 'iPhone 13 Mini',
                'iPhone 12 Pro Max', 'iPhone 12 Pro', 'iPhone 12', 'iPhone 12 Mini',
                'iPhone 11 Pro Max', 'iPhone 11 Pro', 'iPhone 11',
                'iPhone SE (3rd Gen)', 'iPhone SE (2nd Gen)',
                'iPhone XS Max', 'iPhone XS', 'iPhone XR', 'iPhone X',
            ],
            'Xiaomi' => [
                'Xiaomi 14 Ultra', 'Xiaomi 14 Pro', 'Xiaomi 14',
                'Xiaomi 13 Ultra', 'Xiaomi 13 Pro', 'Xiaomi 13',
                'Redmi Note 13 Pro+', 'Redmi Note 13 Pro', 'Redmi Note 13',
                'Redmi Note 12 Pro+', 'Redmi Note 12 Pro', 'Redmi Note 12',
                'Redmi 13C', 'Redmi 12', 'Redmi 12C',
                'POCO X6 Pro', 'POCO X6', 'POCO X5 Pro', 'POCO X5',
                'POCO F5 Pro', 'POCO F5', 'POCO M6 Pro',
            ],
            'OPPO' => [
                'OPPO Find X7 Ultra', 'OPPO Find X7', 'OPPO Find X6 Pro', 'OPPO Find X6',
                'OPPO Reno 11 Pro', 'OPPO Reno 11', 'OPPO Reno 10 Pro+', 'OPPO Reno 10 Pro', 'OPPO Reno 10',
                'OPPO A98', 'OPPO A78', 'OPPO A58', 'OPPO A38', 'OPPO A18',
                'OPPO F25 Pro', 'OPPO F23',
            ],
            'Vivo' => [
                'Vivo X100 Pro', 'Vivo X100', 'Vivo X90 Pro', 'Vivo X90',
                'Vivo V30 Pro', 'Vivo V30', 'Vivo V29 Pro', 'Vivo V29',
                'Vivo Y100', 'Vivo Y78', 'Vivo Y56', 'Vivo Y36', 'Vivo Y27',
                'iQOO 12 Pro', 'iQOO 12', 'iQOO Neo 9 Pro', 'iQOO Neo 9',
            ],
            'Realme' => [
                'Realme GT 5 Pro', 'Realme GT 5', 'Realme GT 3',
                'Realme 12 Pro+', 'Realme 12 Pro', 'Realme 12',
                'Realme 11 Pro+', 'Realme 11 Pro', 'Realme 11',
                'Realme C67', 'Realme C55', 'Realme C53', 'Realme C51',
                'Realme Narzo 60 Pro', 'Realme Narzo 60',
            ],
            'OnePlus' => [
                'OnePlus 12', 'OnePlus 12R', 'OnePlus 11', 'OnePlus 11R',
                'OnePlus Open', 'OnePlus Nord 4', 'OnePlus Nord 3',
                'OnePlus Nord CE 4', 'OnePlus Nord CE 3 Lite',
                'OnePlus 10 Pro', 'OnePlus 10T', 'OnePlus 10R',
            ],
            'Huawei' => [
                'Huawei Mate 60 Pro+', 'Huawei Mate 60 Pro', 'Huawei Mate 60',
                'Huawei P60 Pro', 'Huawei P60', 'Huawei P50 Pro', 'Huawei P50',
                'Huawei Nova 12 Ultra', 'Huawei Nova 12 Pro', 'Huawei Nova 12',
                'Huawei Nova 11 Ultra', 'Huawei Nova 11 Pro', 'Huawei Nova 11',
            ],
            'Google' => [
                'Pixel 8 Pro', 'Pixel 8', 'Pixel 8a',
                'Pixel 7 Pro', 'Pixel 7', 'Pixel 7a',
                'Pixel 6 Pro', 'Pixel 6', 'Pixel 6a',
                'Pixel Fold',
            ],
            'Infinix' => [
                'Infinix Zero 30 5G', 'Infinix Zero 30',
                'Infinix Note 40 Pro', 'Infinix Note 40', 'Infinix Note 30 Pro', 'Infinix Note 30',
                'Infinix Hot 40 Pro', 'Infinix Hot 40', 'Infinix Hot 30',
                'Infinix Smart 8', 'Infinix Smart 7',
            ],
            'Tecno' => [
                'Tecno Phantom V Fold', 'Tecno Phantom V Flip',
                'Tecno Phantom X2 Pro', 'Tecno Phantom X2',
                'Tecno Camon 30 Pro', 'Tecno Camon 30', 'Tecno Camon 20 Pro', 'Tecno Camon 20',
                'Tecno Spark 20 Pro', 'Tecno Spark 20', 'Tecno Spark 10 Pro',
                'Tecno Pop 8', 'Tecno Pop 7',
            ],
            'Nokia' => [
                'Nokia G42', 'Nokia G22', 'Nokia G21',
                'Nokia C32', 'Nokia C22', 'Nokia C12',
                'Nokia XR21', 'Nokia X30',
            ],
            'Motorola' => [
                'Motorola Edge 40 Pro', 'Motorola Edge 40', 'Motorola Edge 40 Neo',
                'Motorola Razr 40 Ultra', 'Motorola Razr 40',
                'Moto G84', 'Moto G73', 'Moto G54', 'Moto G34',
                'Moto E14', 'Moto E13',
            ],
            'Sony' => [
                'Sony Xperia 1 V', 'Sony Xperia 5 V', 'Sony Xperia 10 V',
                'Sony Xperia 1 IV', 'Sony Xperia 5 IV', 'Sony Xperia 10 IV',
                'Sony Xperia Pro-I',
            ],
            'Honor' => [
                'Honor Magic 6 Pro', 'Honor Magic 6', 'Honor Magic V2',
                'Honor 90', 'Honor 90 Lite', 'Honor X9b', 'Honor X8b',
                'Honor X7b', 'Honor X6b', 'Honor X5',
            ],
            'Nothing' => [
                'Nothing Phone (2a)', 'Nothing Phone (2)', 'Nothing Phone (1)',
            ],
            'Asus' => [
                'ROG Phone 8 Pro', 'ROG Phone 8', 'ROG Phone 7 Ultimate', 'ROG Phone 7',
                'Zenfone 11 Ultra', 'Zenfone 10',
            ],
            'Other' => [],
        ];

        $sortOrder = 0;
        foreach ($brands as $brandName => $models) {
            $brand = MobileBrand::create([
                'name' => $brandName,
                'slug' => Str::slug($brandName),
                'is_active' => true,
                'sort_order' => $sortOrder++,
            ]);

            $modelOrder = 0;
            foreach ($models as $modelName) {
                MobileModel::create([
                    'brand_id' => $brand->id,
                    'name' => $modelName,
                    'slug' => Str::slug($modelName) . '-' . $modelOrder,
                    'is_active' => true,
                    'sort_order' => $modelOrder++,
                ]);
            }
        }
    }
}
