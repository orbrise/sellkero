<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Location;
use App\Models\Listing;
use App\Models\ListingImage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ListingSeeder extends Seeder
{
    public function run(): void
    {
        // Get some users
        $users = User::all();
        if ($users->isEmpty()) {
            $users = collect([
                User::create([
                    'name' => 'Ahmed Khan',
                    'email' => 'ahmed@example.com',
                    'password' => bcrypt('password'),
                    'phone' => '0300-1234567',
                    'is_verified' => true,
                ]),
                User::create([
                    'name' => 'Sara Ali',
                    'email' => 'sara@example.com',
                    'password' => bcrypt('password'),
                    'phone' => '0321-9876543',
                    'is_verified' => true,
                ]),
                User::create([
                    'name' => 'Muhammad Hassan',
                    'email' => 'hassan@example.com',
                    'password' => bcrypt('password'),
                    'phone' => '0333-5555555',
                    'is_verified' => false,
                ]),
            ]);
        }

        $categories = Category::whereNull('parent_id')->get();
        $locations = Location::whereNull('parent_id')->get();

        $sampleListings = [
            // Mobile Phones
            [
                'category' => 'Mobile Phones',
                'listings' => [
                    ['title' => 'iPhone 14 Pro Max 256GB Deep Purple - PTA Approved', 'price' => 325000, 'condition' => 'used', 'image' => 'https://images.unsplash.com/photo-1678685888221-cda773a3dcdb?w=800'],
                    ['title' => 'Samsung Galaxy S23 Ultra 512GB Phantom Black', 'price' => 295000, 'condition' => 'used', 'image' => 'https://images.unsplash.com/photo-1610945265064-0e34e5519bbf?w=800'],
                    ['title' => 'OnePlus 11 5G 16GB/256GB Eternal Green', 'price' => 175000, 'condition' => 'new', 'image' => 'https://images.unsplash.com/photo-1598327105666-5b89351aff97?w=800'],
                    ['title' => 'Google Pixel 7 Pro 128GB Snow White', 'price' => 145000, 'condition' => 'used', 'image' => 'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?w=800'],
                    ['title' => 'iPhone 15 Pro Max 256GB Natural Titanium', 'price' => 485000, 'condition' => 'new', 'image' => 'https://images.unsplash.com/photo-1696446701796-da61225697cc?w=800'],
                    ['title' => 'Samsung Galaxy Z Fold 5 512GB Icy Blue', 'price' => 450000, 'condition' => 'used', 'image' => 'https://images.unsplash.com/photo-1628744448840-55bdb2497bd4?w=800'],
                ]
            ],
            // Cars
            [
                'category' => 'Cars',
                'listings' => [
                    ['title' => 'Toyota Corolla GLi 2022 - First Owner White Color', 'price' => 5500000, 'condition' => 'used', 'image' => 'https://images.unsplash.com/photo-1621007947382-bb3c3994e3fb?w=800'],
                    ['title' => 'Honda Civic Turbo RS 2023 Pearl White', 'price' => 7200000, 'condition' => 'used', 'image' => 'https://images.unsplash.com/photo-1619767886558-efdc259cde1a?w=800'],
                    ['title' => 'Suzuki Alto VXR 2021 Silver - Low Mileage', 'price' => 2150000, 'condition' => 'used', 'image' => 'https://images.unsplash.com/photo-1609521263047-f8f205293f24?w=800'],
                    ['title' => 'Toyota Yaris Ativ X 2022 Gun Metallic', 'price' => 4800000, 'condition' => 'used', 'image' => 'https://images.unsplash.com/photo-1550355291-bbee04a92027?w=800'],
                    ['title' => 'Honda City 1.5 CVT 2023 Platinum White', 'price' => 5200000, 'condition' => 'new', 'image' => 'https://images.unsplash.com/photo-1580273916550-e323be2ae537?w=800'],
                ]
            ],
            // Houses
            [
                'category' => 'Houses',
                'listings' => [
                    ['title' => '5 Marla Double Storey House DHA Phase 8', 'price' => 28500000, 'condition' => 'used', 'image' => 'https://images.unsplash.com/photo-1564013799919-ab600027ffc6?w=800'],
                    ['title' => '10 Marla Brand New House Bahria Town', 'price' => 45000000, 'condition' => 'new', 'image' => 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=800'],
                    ['title' => '3 Bed Apartment Askari 11 - Ground Floor', 'price' => 25000000, 'condition' => 'used', 'image' => 'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?w=800'],
                    ['title' => '1 Kanal Luxury House Valencia Town', 'price' => 75000000, 'condition' => 'new', 'image' => 'https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?w=800'],
                ]
            ],
            // Electronics
            [
                'category' => 'Electronics & Home Appliances',
                'listings' => [
                    ['title' => 'MacBook Pro 14" M3 Pro 18GB/512GB Space Black', 'price' => 550000, 'condition' => 'new', 'image' => 'https://images.unsplash.com/photo-1517336714731-489689fd1ca8?w=800'],
                    ['title' => 'Sony PlayStation 5 Disc Edition + 2 Controllers', 'price' => 135000, 'condition' => 'used', 'image' => 'https://images.unsplash.com/photo-1606144042614-b2417e99c4e3?w=800'],
                    ['title' => 'LG 55" OLED 4K Smart TV - C3 Series', 'price' => 285000, 'condition' => 'new', 'image' => 'https://images.unsplash.com/photo-1593359677879-a4bb92f829d1?w=800'],
                    ['title' => 'Dell XPS 15 - Core i7 12th Gen 16GB/512GB', 'price' => 320000, 'condition' => 'used', 'image' => 'https://images.unsplash.com/photo-1593642632559-0c6d3fc62b89?w=800'],
                ]
            ],
            // Furniture
            [
                'category' => 'Furniture & Home Decor',
                'listings' => [
                    ['title' => '7 Seater Luxury Sofa Set - Imported Fabric', 'price' => 185000, 'condition' => 'new', 'image' => 'https://images.unsplash.com/photo-1555041469-a586c61ea9bc?w=800'],
                    ['title' => 'King Size Bed with Side Tables - Sheesham Wood', 'price' => 125000, 'condition' => 'new', 'image' => 'https://images.unsplash.com/photo-1505693416388-ac5ce068fe85?w=800'],
                    ['title' => '6 Chair Dining Table Set - Glass Top', 'price' => 85000, 'condition' => 'used', 'image' => 'https://images.unsplash.com/photo-1617806118233-18e1de247200?w=800'],
                ]
            ],
        ];

        foreach ($sampleListings as $categoryData) {
            $category = $categories->firstWhere('name', $categoryData['category']);
            if (!$category) continue;

            foreach ($categoryData['listings'] as $listingData) {
                $user = $users->random();
                $location = $locations->random();
                $area = $location->children->random() ?? $location;

                $listing = Listing::create([
                    'title' => $listingData['title'],
                    'slug' => Str::slug($listingData['title']) . '-' . Str::random(6),
                    'description' => $this->generateDescription($listingData['title']),
                    'price' => $listingData['price'],
                    'category_id' => $category->id,
                    'user_id' => $user->id,
                    'location_id' => $area->id,
                    'address' => $area->name . ', ' . $location->name,
                    'phone' => $user->phone,
                    'condition' => $listingData['condition'],
                    'is_featured' => rand(0, 1) === 1,
                    'is_active' => true,
                    'status' => 'approved',
                    'views_count' => rand(10, 500),
                    'created_at' => now()->subDays(rand(0, 30))->subHours(rand(0, 23)),
                ]);

                // Add image
                ListingImage::create([
                    'listing_id' => $listing->id,
                    'image_path' => $listingData['image'],
                    'is_cover' => true,
                    'sort_order' => 0,
                ]);
            }
        }
    }

    private function generateDescription(string $title): string
    {
        return "This is a {$title}.\n\nCondition is excellent, well maintained and properly taken care of.\n\nSerious buyers only. Price is slightly negotiable.\n\nContact for more details.\n\nNo exchange offers please.";
    }
}
