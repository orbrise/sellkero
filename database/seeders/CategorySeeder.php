<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        // Define form field templates
        $mobilePhoneFields = [
            [
                'name' => 'mobile_brand_id',
                'label' => 'Brand',
                'type' => 'searchable_select',
                'required' => true,
                'source' => 'mobile_brands',
            ],
            [
                'name' => 'mobile_model_id',
                'label' => 'Model',
                'type' => 'searchable_select',
                'required' => false,
                'depends_on' => 'mobile_brand_id',
                'source' => 'mobile_models',
            ],
            [
                'name' => 'condition',
                'label' => 'Condition',
                'type' => 'searchable_select',
                'required' => true,
                'options' => [
                    ['id' => 'new', 'name' => 'New'],
                    ['id' => 'used', 'name' => 'Used'],
                    ['id' => 'refurbished', 'name' => 'Refurbished'],
                    ['id' => 'for_parts', 'name' => 'For Parts / Not Working'],
                ],
            ],
            [
                'name' => 'pta_status',
                'label' => 'PTA Status',
                'type' => 'button_group',
                'required' => false,
                'options' => [
                    ['id' => 'pta_approved', 'name' => 'PTA Approved'],
                    ['id' => 'non_pta', 'name' => 'Non PTA'],
                ],
            ],
        ];

        $tabletFields = [
            [
                'name' => 'mobile_brand_id',
                'label' => 'Brand',
                'type' => 'searchable_select',
                'required' => true,
                'source' => 'mobile_brands',
            ],
            [
                'name' => 'condition',
                'label' => 'Condition',
                'type' => 'searchable_select',
                'required' => true,
                'options' => [
                    ['id' => 'new', 'name' => 'New'],
                    ['id' => 'used', 'name' => 'Used'],
                    ['id' => 'refurbished', 'name' => 'Refurbished'],
                    ['id' => 'for_parts', 'name' => 'For Parts / Not Working'],
                ],
            ],
            [
                'name' => 'pta_status',
                'label' => 'PTA Status',
                'type' => 'button_group',
                'required' => false,
                'options' => [
                    ['id' => 'pta_approved', 'name' => 'PTA Approved'],
                    ['id' => 'non_pta', 'name' => 'Non PTA'],
                ],
            ],
        ];

        $smartWatchFields = [
            [
                'name' => 'mobile_brand_id',
                'label' => 'Brand',
                'type' => 'searchable_select',
                'required' => false,
                'source' => 'mobile_brands',
            ],
            [
                'name' => 'condition',
                'label' => 'Condition',
                'type' => 'button_group',
                'required' => true,
                'options' => [
                    ['id' => 'new', 'name' => 'New'],
                    ['id' => 'used', 'name' => 'Used'],
                ],
            ],
        ];

        $chargerFields = [
            [
                'name' => 'device_type',
                'label' => 'Device Type',
                'type' => 'button_group',
                'required' => true,
                'options' => [
                    ['id' => 'tablet', 'name' => 'Tablet'],
                    ['id' => 'mobile', 'name' => 'Mobile'],
                    ['id' => 'smart_watch', 'name' => 'Smart Watch'],
                ],
            ],
            [
                'name' => 'accessory_type',
                'label' => 'Type',
                'type' => 'searchable_select',
                'required' => true,
                'options' => [
                    ['id' => 'ios', 'name' => 'iOS'],
                    ['id' => 'micro_usb', 'name' => 'Micro-USB/Android'],
                    ['id' => 'usb_type_c', 'name' => 'USB Type-C'],
                    ['id' => 'wireless', 'name' => 'Wireless'],
                    ['id' => 'car_charger', 'name' => 'Car Charger'],
                    ['id' => 'others', 'name' => 'Others'],
                ],
            ],
            [
                'name' => 'condition',
                'label' => 'Condition',
                'type' => 'button_group',
                'required' => true,
                'options' => [
                    ['id' => 'new', 'name' => 'New'],
                    ['id' => 'used', 'name' => 'Used'],
                ],
            ],
        ];

        $chargingCableFields = [
            [
                'name' => 'accessory_type',
                'label' => 'Type',
                'type' => 'searchable_select',
                'required' => true,
                'options' => [
                    ['id' => 'ios', 'name' => 'iOS'],
                    ['id' => 'micro_usb', 'name' => 'Micro-USB/Android'],
                    ['id' => 'usb_type_c', 'name' => 'USB Type-C'],
                    ['id' => 'others', 'name' => 'Others'],
                ],
            ],
            [
                'name' => 'condition',
                'label' => 'Condition',
                'type' => 'button_group',
                'required' => true,
                'options' => [
                    ['id' => 'new', 'name' => 'New'],
                    ['id' => 'used', 'name' => 'Used'],
                ],
            ],
        ];

        $coversCasesFields = [
            [
                'name' => 'device_type',
                'label' => 'Type',
                'type' => 'button_group',
                'required' => true,
                'options' => [
                    ['id' => 'tablet', 'name' => 'Tablet'],
                    ['id' => 'mobile', 'name' => 'Mobile'],
                    ['id' => 'smart_watch', 'name' => 'Smart Watch'],
                ],
            ],
            [
                'name' => 'condition',
                'label' => 'Condition',
                'type' => 'button_group',
                'required' => true,
                'options' => [
                    ['id' => 'new', 'name' => 'New'],
                    ['id' => 'used', 'name' => 'Used'],
                ],
            ],
        ];

        $screenProtectorFields = [
            [
                'name' => 'device_type',
                'label' => 'Type',
                'type' => 'button_group',
                'required' => true,
                'options' => [
                    ['id' => 'tablet', 'name' => 'Tablet'],
                    ['id' => 'mobile', 'name' => 'Mobile'],
                    ['id' => 'smart_watch', 'name' => 'Smart Watch'],
                ],
            ],
        ];

        $headphonesEarphonesFields = [
            [
                'name' => 'accessory_type',
                'label' => 'Type',
                'type' => 'searchable_select',
                'required' => true,
                'options' => [
                    ['id' => 'wired', 'name' => 'Wired'],
                    ['id' => 'wireless', 'name' => 'Wireless/Bluetooth'],
                    ['id' => 'tws', 'name' => 'TWS (True Wireless)'],
                    ['id' => 'gaming', 'name' => 'Gaming'],
                    ['id' => 'others', 'name' => 'Others'],
                ],
            ],
            [
                'name' => 'condition',
                'label' => 'Condition',
                'type' => 'button_group',
                'required' => true,
                'options' => [
                    ['id' => 'new', 'name' => 'New'],
                    ['id' => 'used', 'name' => 'Used'],
                ],
            ],
        ];

        $powerBankFields = [
            [
                'name' => 'accessory_type',
                'label' => 'Capacity',
                'type' => 'searchable_select',
                'required' => true,
                'options' => [
                    ['id' => 'less_5000', 'name' => 'Less than 5000 mAh'],
                    ['id' => '5000_10000', 'name' => '5000-10000 mAh'],
                    ['id' => '10000_20000', 'name' => '10000-20000 mAh'],
                    ['id' => '20000_plus', 'name' => '20000+ mAh'],
                ],
            ],
            [
                'name' => 'condition',
                'label' => 'Condition',
                'type' => 'button_group',
                'required' => true,
                'options' => [
                    ['id' => 'new', 'name' => 'New'],
                    ['id' => 'used', 'name' => 'Used'],
                ],
            ],
        ];

        $externalMemoryFields = [
            [
                'name' => 'accessory_type',
                'label' => 'Type',
                'type' => 'searchable_select',
                'required' => true,
                'options' => [
                    ['id' => 'sd_card', 'name' => 'SD Card'],
                    ['id' => 'micro_sd', 'name' => 'Micro SD Card'],
                    ['id' => 'usb_drive', 'name' => 'USB Flash Drive'],
                    ['id' => 'otg', 'name' => 'OTG Drive'],
                    ['id' => 'others', 'name' => 'Others'],
                ],
            ],
            [
                'name' => 'condition',
                'label' => 'Condition',
                'type' => 'button_group',
                'required' => true,
                'options' => [
                    ['id' => 'new', 'name' => 'New'],
                    ['id' => 'used', 'name' => 'Used'],
                ],
            ],
        ];

        $simpleAccessoryFields = [
            [
                'name' => 'device_type',
                'label' => 'Device Type',
                'type' => 'button_group',
                'required' => true,
                'options' => [
                    ['id' => 'tablet', 'name' => 'Tablet'],
                    ['id' => 'mobile', 'name' => 'Mobile'],
                    ['id' => 'smart_watch', 'name' => 'Smart Watch'],
                ],
            ],
            [
                'name' => 'condition',
                'label' => 'Condition',
                'type' => 'button_group',
                'required' => true,
                'options' => [
                    ['id' => 'new', 'name' => 'New'],
                    ['id' => 'used', 'name' => 'Used'],
                ],
            ],
        ];

        $basicConditionFields = [
            [
                'name' => 'condition',
                'label' => 'Condition',
                'type' => 'button_group',
                'required' => true,
                'options' => [
                    ['id' => 'new', 'name' => 'New'],
                    ['id' => 'used', 'name' => 'Used'],
                ],
            ],
        ];

        $categories = [
            [
                'name' => 'Mobiles',
                'icon' => '📱',
                'subcategories' => [
                    [
                        'name' => 'Mobile Phones',
                        'form_fields' => $mobilePhoneFields,
                    ],
                    [
                        'name' => 'Tablets',
                        'form_fields' => $tabletFields,
                    ],
                    [
                        'name' => 'Accessories',
                        'subcategories' => [
                            ['name' => 'Chargers', 'form_fields' => $chargerFields],
                            ['name' => 'Charging Cables', 'form_fields' => $chargingCableFields],
                            ['name' => 'Covers & Cases', 'form_fields' => $coversCasesFields],
                            ['name' => 'Screen Protectors', 'form_fields' => $screenProtectorFields],
                            ['name' => 'Mobile Stands', 'form_fields' => $simpleAccessoryFields],
                            ['name' => 'Headphones', 'form_fields' => $headphonesEarphonesFields],
                            ['name' => 'Earphones', 'form_fields' => $headphonesEarphonesFields],
                            ['name' => 'Converters', 'form_fields' => $simpleAccessoryFields],
                            ['name' => 'Ring Lights', 'form_fields' => $basicConditionFields],
                            ['name' => 'Selfie Sticks', 'form_fields' => $basicConditionFields],
                            ['name' => 'Power Banks', 'form_fields' => $powerBankFields],
                            ['name' => 'External Memory', 'form_fields' => $externalMemoryFields],
                            ['name' => 'Keyboards', 'form_fields' => $simpleAccessoryFields],
                            ['name' => 'Smartphone Lenses', 'form_fields' => $basicConditionFields],
                            ['name' => 'Stylus Pens', 'form_fields' => $basicConditionFields],
                            ['name' => 'App-Enabled Gadgets', 'form_fields' => $basicConditionFields],
                            ['name' => 'Screens', 'form_fields' => $simpleAccessoryFields],
                            ['name' => 'Smart Watch Accessories', 'form_fields' => $basicConditionFields],
                            ['name' => 'Other Accessories', 'form_fields' => $basicConditionFields],
                        ],
                    ],
                    [
                        'name' => 'Smart Watches',
                        'form_fields' => $smartWatchFields,
                    ],
                    [
                        'name' => 'Landline Phones',
                        'form_fields' => $basicConditionFields,
                    ],
                ],
            ],
            [
                'name' => 'Vehicles',
                'icon' => '🚗',
                'subcategories' => [
                    ['name' => 'Cars'],
                    ['name' => 'Cars on Installments'],
                    ['name' => 'Buses, Vans & Trucks'],
                    ['name' => 'Rickshaw & Chingchi'],
                    ['name' => 'Tractors & Trailers'],
                    ['name' => 'Boats'],
                    ['name' => 'Other Vehicles'],
                ],
            ],
            [
                'name' => 'Motorcycles',
                'icon' => '🏍️',
                'subcategories' => [
                    ['name' => 'Motorcycles'],
                    ['name' => 'Spare Parts'],
                    ['name' => 'Bicycles'],
                    ['name' => 'Scooters'],
                    ['name' => 'ATV & Quads'],
                ],
            ],
            [
                'name' => 'Property for Sale',
                'icon' => '🏠',
                'subcategories' => [
                    ['name' => 'Houses'],
                    ['name' => 'Apartments & Flats'],
                    ['name' => 'Portions & Floors'],
                    ['name' => 'Shops, Offices & Commercial Spaces'],
                    ['name' => 'Land & Plots'],
                ],
            ],
            [
                'name' => 'Property for Rent',
                'icon' => '🏢',
                'subcategories' => [
                    ['name' => 'Houses'],
                    ['name' => 'Apartments & Flats'],
                    ['name' => 'Portions & Floors'],
                    ['name' => 'Shops, Offices & Commercial Spaces'],
                    ['name' => 'Rooms'],
                    ['name' => 'Vacation Rentals'],
                ],
            ],
            [
                'name' => 'Electronics & Home Appliances',
                'icon' => '💻',
                'subcategories' => [
                    ['name' => 'Computers & Laptops'],
                    ['name' => 'TVs & Video'],
                    ['name' => 'Cameras & Accessories'],
                    ['name' => 'Games & Entertainment'],
                    ['name' => 'Kitchen Appliances'],
                    ['name' => 'AC & Coolers'],
                    ['name' => 'Fridges & Freezers'],
                    ['name' => 'Washing Machines & Dryers'],
                    ['name' => 'Generators, UPS & Power Solutions'],
                    ['name' => 'Other Electronics'],
                ],
            ],
            [
                'name' => 'Bikes',
                'icon' => '🚴',
                'subcategories' => [
                    ['name' => 'Bicycles'],
                    ['name' => 'Electric Bikes'],
                    ['name' => 'Bike Accessories'],
                ],
            ],
            [
                'name' => 'Business, Industrial & Agriculture',
                'icon' => '🏭',
                'subcategories' => [
                    ['name' => 'Business for Sale'],
                    ['name' => 'Food & Restaurant'],
                    ['name' => 'Construction & Heavy Machinery'],
                    ['name' => 'Agriculture'],
                    ['name' => 'Medical & Pharma'],
                    ['name' => 'Trade & Industrial'],
                    ['name' => 'Other Business & Industry'],
                ],
            ],
            [
                'name' => 'Services',
                'icon' => '🔧',
                'subcategories' => [
                    ['name' => 'Home Services'],
                    ['name' => 'Education & Classes'],
                    ['name' => 'Health & Beauty'],
                    ['name' => 'Travel & Visa'],
                    ['name' => 'Car Services'],
                    ['name' => 'Electronics Repair'],
                    ['name' => 'Event Services'],
                    ['name' => 'Other Services'],
                ],
            ],
            [
                'name' => 'Jobs',
                'icon' => '💼',
                'subcategories' => [
                    ['name' => 'Accounting & Finance'],
                    ['name' => 'IT & Software'],
                    ['name' => 'Marketing'],
                    ['name' => 'Sales'],
                    ['name' => 'Education'],
                    ['name' => 'Healthcare'],
                    ['name' => 'Engineering'],
                    ['name' => 'Customer Service'],
                    ['name' => 'HR & Recruiting'],
                    ['name' => 'Other Jobs'],
                ],
            ],
            [
                'name' => 'Animals',
                'icon' => '🐕',
                'subcategories' => [
                    ['name' => 'Dogs'],
                    ['name' => 'Cats'],
                    ['name' => 'Birds'],
                    ['name' => 'Fish & Aquarium'],
                    ['name' => 'Livestock'],
                    ['name' => 'Pet Food & Accessories'],
                    ['name' => 'Other Animals'],
                ],
            ],
            [
                'name' => 'Furniture & Home Decor',
                'icon' => '🛋️',
                'subcategories' => [
                    ['name' => 'Sofa & Chairs'],
                    ['name' => 'Beds & Wardrobes'],
                    ['name' => 'Tables & Dining'],
                    ['name' => 'Home Decoration'],
                    ['name' => 'Garden & Outdoor'],
                    ['name' => 'Rugs & Carpets'],
                    ['name' => 'Office Furniture'],
                    ['name' => 'Other Household Items'],
                ],
            ],
            [
                'name' => 'Fashion & Beauty',
                'icon' => '👗',
                'subcategories' => [
                    ['name' => 'Clothes'],
                    ['name' => 'Shoes'],
                    ['name' => 'Watches'],
                    ['name' => 'Bags'],
                    ['name' => 'Jewelry'],
                    ['name' => 'Makeup & Skincare'],
                    ['name' => 'Wedding'],
                    ['name' => 'Other Fashion'],
                ],
            ],
            [
                'name' => 'Books, Sports & Hobbies',
                'icon' => '📚',
                'subcategories' => [
                    ['name' => 'Books & Magazines'],
                    ['name' => 'Sports Equipment'],
                    ['name' => 'Musical Instruments'],
                    ['name' => 'Gym & Fitness'],
                    ['name' => 'Other Hobbies'],
                ],
            ],
            [
                'name' => 'Kids',
                'icon' => '🧸',
                'subcategories' => [
                    ['name' => 'Toys'],
                    ['name' => 'Kids Clothing'],
                    ['name' => 'Baby Gear'],
                    ['name' => 'Prams & Walkers'],
                    ['name' => 'Kids Furniture'],
                    ['name' => 'Kids Accessories'],
                ],
            ],
        ];

        foreach ($categories as $index => $categoryData) {
            $category = Category::create([
                'name' => $categoryData['name'],
                'slug' => Str::slug($categoryData['name']),
                'icon' => $categoryData['icon'],
                'sort_order' => $index,
                'is_active' => true,
            ]);

            if (isset($categoryData['subcategories'])) {
                foreach ($categoryData['subcategories'] as $subIndex => $subData) {
                    $subName = is_array($subData) ? $subData['name'] : $subData;
                    $formFields = is_array($subData) ? ($subData['form_fields'] ?? null) : null;
                    
                    $subcategory = Category::create([
                        'name' => $subName,
                        'slug' => Str::slug($categoryData['name'] . '-' . $subName),
                        'parent_id' => $category->id,
                        'sort_order' => $subIndex,
                        'is_active' => true,
                        'form_fields' => $formFields,
                    ]);

                    // Create sub-subcategories (level 3) if exists
                    if (is_array($subData) && isset($subData['subcategories'])) {
                        foreach ($subData['subcategories'] as $subSubIndex => $subSubData) {
                            $subSubName = is_array($subSubData) ? $subSubData['name'] : $subSubData;
                            $subSubFormFields = is_array($subSubData) ? ($subSubData['form_fields'] ?? null) : null;
                            
                            Category::create([
                                'name' => $subSubName,
                                'slug' => Str::slug($categoryData['name'] . '-' . $subName . '-' . $subSubName),
                                'parent_id' => $subcategory->id,
                                'sort_order' => $subSubIndex,
                                'is_active' => true,
                                'form_fields' => $subSubFormFields,
                            ]);
                        }
                    }
                }
            }
        }
    }
}
