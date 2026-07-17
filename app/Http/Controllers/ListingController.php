<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Listing;
use App\Models\ListingImage;
use App\Models\Location;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;
use Intervention\Image\Laravel\Facades\Image;
use Intervention\Image\Encoders\WebpEncoder;
use Intervention\Image\Encoders\JpegEncoder;

class ListingController extends Controller
{
    public function show(string $id): Response
    {
        // Find by ID
        $listing = Listing::with(['category', 'user', 'location', 'images', 'mobileBrand', 'mobileModel'])
            ->findOrFail((int) $id);
        
        // Increment views
        $listing->increment('views_count');
        
        // Get similar listings
        $similarListings = Listing::where('category_id', $listing->category_id)
            ->where('id', '!=', $listing->id)
            ->where('status', 'approved')
            ->where('is_active', true)
            ->with(['images', 'location'])
            ->limit(4)
            ->get();
        
        return Inertia::render('ListingDetail', [
            'listing' => $listing,
            'similarListings' => $similarListings,
        ]);
    }

    public function create(): Response
    {
        // Get all parent categories with their children (3 levels deep)
        $categories = Category::whereNull('parent_id')
            ->with(['children' => function ($query) {
                $query->where('is_active', true)
                    ->orderBy('sort_order')
                    ->with(['children' => function ($q) {
                        $q->where('is_active', true)->orderBy('sort_order');
                    }]);
            }])
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();
        
        // Get all locations with children
        $locations = Location::whereNull('parent_id')
            ->with(['children' => function ($query) {
                $query->where('is_active', true)->orderBy('name');
            }])
            ->where('is_active', true)
            ->orderBy('name')
            ->get();
        
        return Inertia::render('PostAd', [
            'categories' => $categories,
            'locations' => $locations,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'min:10', 'max:70'],
            'description' => ['required', 'string', 'min:20', 'max:4096'],
            'price' => ['required', 'numeric', 'min:0'],
            'category_id' => ['required', 'exists:categories,id'],
            'location_id' => ['required', 'exists:locations,id'],
            'phone' => ['nullable', 'string'],
            'condition' => ['nullable', 'in:new,used,refurbished,for_parts'],
            // Mobile specific
            'mobile_brand_id' => ['nullable', 'exists:mobile_brands,id'],
            'mobile_model_id' => ['nullable', 'exists:mobile_models,id'],
            'pta_status' => ['nullable', 'in:pta_approved,non_pta,jv'],
            // Accessory specific
            'device_type' => ['nullable', 'string'],
            'accessory_type' => ['nullable', 'string'],
            // Images
            'images' => ['nullable', 'array', 'max:12'],
            'images.*' => ['image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
        ]);

        // Create listing
        $listing = Listing::create([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'price' => $validated['price'],
            'category_id' => $validated['category_id'],
            'location_id' => $validated['location_id'],
            'user_id' => Auth::id(),
            'phone' => $validated['phone'] ?? Auth::user()->phone,
            'condition' => $validated['condition'] ?? null,
            'mobile_brand_id' => $validated['mobile_brand_id'] ?? null,
            'mobile_model_id' => $validated['mobile_model_id'] ?? null,
            'pta_status' => $validated['pta_status'] ?? null,
            'device_type' => $validated['device_type'] ?? null,
            'accessory_type' => $validated['accessory_type'] ?? null,
            'status' => 'approved', // Auto-approve for now
            'is_active' => true,
            'expires_at' => now()->addDays(30),
        ]);

        // Handle image uploads
        if ($request->hasFile('images')) {
            $sortOrder = 0;
            $listingDir = 'listings/' . $listing->id;
            
            // Ensure directory exists
            Storage::disk('public')->makeDirectory($listingDir);
            
            foreach ($request->file('images') as $image) {
                // Skip if image is null or invalid
                if (!$image || !$image->isValid()) {
                    continue;
                }
                
                $filename = Str::uuid();
                
                // Read image from file contents (more reliable across platforms)
                $imageData = file_get_contents($image->getPathname());
                $img = Image::read($imageData);
                
                // Resize if larger than 1200px while maintaining aspect ratio
                $img->scaleDown(width: 1200, height: 1200);
                
                // Save optimized JPEG version (for fallback/compatibility)
                $jpegPath = $listingDir . '/' . $filename . '.jpg';
                $jpegEncoded = $img->encode(new JpegEncoder(quality: 85));
                Storage::disk('public')->put($jpegPath, $jpegEncoded->toString());
                
                // Save WebP version (smaller file size, modern browsers)
                $webpPath = $listingDir . '/' . $filename . '.webp';
                $webpEncoded = $img->encode(new WebpEncoder(quality: 80));
                Storage::disk('public')->put($webpPath, $webpEncoded->toString());
                
                // Create thumbnail from the already loaded image (300px for listing cards)
                $thumb = Image::read($imageData);
                $thumb->scaleDown(width: 300, height: 300);
                
                $thumbPath = $listingDir . '/' . $filename . '_thumb.webp';
                $thumbEncoded = $thumb->encode(new WebpEncoder(quality: 75));
                Storage::disk('public')->put($thumbPath, $thumbEncoded->toString());
                
                ListingImage::create([
                    'listing_id' => $listing->id,
                    'image_path' => $jpegPath,
                    'webp_path' => $webpPath,
                    'thumbnail_path' => $thumbPath,
                    'is_cover' => $sortOrder === 0,
                    'sort_order' => $sortOrder++,
                ]);
            }
        }

        return redirect()->route('listing.show', $listing->id)
            ->with('success', 'Your ad has been posted successfully!');
    }
}
