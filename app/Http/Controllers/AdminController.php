<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\TeamMember;
use App\Models\ConservationArea;
use App\Models\Experience;
use App\Models\Article;
use App\Models\Spot;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    /**
     * Display Login page or Dashboard.
     */
    public function index()
    {
        if (session('admin_logged_in')) {
            $this->checkAuth();

            // Paginated items to save space and avoid N+1 queries
            $team = TeamMember::orderBy('order_weight')->paginate(5, ['*'], 'team_page')->appends(['tab' => 'tab-team'] + request()->except('tab'));
            $areas = ConservationArea::orderBy('id', 'desc')->paginate(5, ['*'], 'hex_page')->appends(['tab' => 'tab-conservation'] + request()->except('tab'));
            $packages = Experience::paginate(5, ['*'], 'package_page')->appends(['tab' => 'tab-packages'] + request()->except('tab'));
            $articles = Article::paginate(5, ['*'], 'article_page')->appends(['tab' => 'tab-articles'] + request()->except('tab'));
            $spots = Spot::orderBy('id', 'desc')->paginate(5, ['*'], 'spot_page')->appends(['tab' => 'tab-spots'] + request()->except('tab'));
            $bookings = \App\Models\Booking::with('experience')->orderBy('created_at', 'desc')->paginate(5, ['*'], 'booking_page')->appends(['tab' => 'tab-bookings'] + request()->except('tab'));
            $gallery = \App\Models\GalleryItem::orderBy('id', 'desc')->paginate(5, ['*'], 'gallery_page')->appends(['tab' => 'tab-gallery'] + request()->except('tab'));
            $products = \App\Models\Product::orderBy('id', 'desc')->paginate(5, ['*'], 'product_page')->appends(['tab' => 'tab-products'] + request()->except('tab'));
            
            $settings = [
                'hero_title_id' => \App\Models\Setting::get('hero_title_id', ''),
                'hero_title_en' => \App\Models\Setting::get('hero_title_en', ''),
                'hero_desc_id' => \App\Models\Setting::get('hero_desc_id', ''),
                'hero_desc_en' => \App\Models\Setting::get('hero_desc_en', ''),
                'hero_youtube_id' => \App\Models\Setting::get('hero_youtube_id', 'A6rSeLzvClg'),
                'story_title_id' => \App\Models\Setting::get('story_title_id', ''),
                'story_title_en' => \App\Models\Setting::get('story_title_en', ''),
                'story_desc_id' => \App\Models\Setting::get('story_desc_id', ''),
                'story_desc_en' => \App\Models\Setting::get('story_desc_en', ''),
                'story_image' => \App\Models\Setting::get('story_image', ''),
                
                'about_title_id' => \App\Models\Setting::get('about_title_id', ''),
                'about_title_en' => \App\Models\Setting::get('about_title_en', ''),
                'about_desc_id' => \App\Models\Setting::get('about_desc_id', ''),
                'about_desc_en' => \App\Models\Setting::get('about_desc_en', ''),
                'about_image' => \App\Models\Setting::get('about_image', ''),
                
                'conservation_title_id' => \App\Models\Setting::get('conservation_title_id', ''),
                'conservation_title_en' => \App\Models\Setting::get('conservation_title_en', ''),
                'conservation_desc_id' => \App\Models\Setting::get('conservation_desc_id', ''),
                'conservation_desc_en' => \App\Models\Setting::get('conservation_desc_en', ''),
                'conservation_image' => \App\Models\Setting::get('conservation_image', ''),
                
                'commerce_title_id' => \App\Models\Setting::get('commerce_title_id', ''),
                'commerce_title_en' => \App\Models\Setting::get('commerce_title_en', ''),
                'commerce_desc_id' => \App\Models\Setting::get('commerce_desc_id', ''),
                'commerce_desc_en' => \App\Models\Setting::get('commerce_desc_en', ''),
                'commerce_image' => \App\Models\Setting::get('commerce_image', ''),
                
                'gallery_title_id' => \App\Models\Setting::get('gallery_title_id', ''),
                'gallery_title_en' => \App\Models\Setting::get('gallery_title_en', ''),
                'gallery_desc_id' => \App\Models\Setting::get('gallery_desc_id', ''),
                'gallery_desc_en' => \App\Models\Setting::get('gallery_desc_en', ''),
                'gallery_image' => \App\Models\Setting::get('gallery_image', ''),
            ];

            return view('admin.dashboard', compact('team', 'areas', 'packages', 'articles', 'spots', 'bookings', 'gallery', 'products', 'settings'));
        }

        return view('admin.login');
    }

    /**
     * Login request handler.
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $user = User::where('email', $request->email)->first();

        if ($user && Hash::check($request->password, $user->password)) {
            if ($user->role !== 'admin') {
                return redirect()->back()
                    ->withInput($request->only('email'))
                    ->withErrors(['login_error' => 'Unauthorized access. Only admins can sign in here.']);
            }
            session(['admin_logged_in' => true, 'admin_user' => $user->name]);
            return redirect()->route('admin')->with('admin_success', 'Welcome to Admin Control Panel!');
        }

        return redirect()->back()
            ->withInput($request->only('email'))
            ->withErrors(['login_error' => 'Invalid email or password.']);
    }

    /**
     * Logout handler.
     */
    public function logout()
    {
        session()->forget(['admin_logged_in', 'admin_user']);
        return redirect()->route('admin')->with('admin_success', 'Successfully logged out.');
    }

    /**
     * Helper to handle file uploads, validate size (max 2MB), and scale using GD.
     */
    private function handleImageUpload(Request $request, $fieldName, $folderName)
    {
        if ($request->hasFile($fieldName)) {
            $request->validate([
                $fieldName => 'image|max:2048', // Max 2MB
            ]);

            $file = $request->file($fieldName);
            $filename = uniqid($folderName . '_') . '.jpg';
            $destinationFolder = storage_path('app/public/' . $folderName);
            $destinationPath = $destinationFolder . '/' . $filename;

            $scaled = $this->scaleAndSaveImage($file, $destinationPath, 1200, 1200, 80);

            if ($scaled) {
                return $folderName . '/' . $filename;
            } else {
                $file->storeAs('public/' . $folderName, $filename);
                return $folderName . '/' . $filename;
            }
        }
        return null;
    }

    /* ==========================================
       TEAM MEMBERS CRUD
       ========================================== */

    public function addTeam(Request $request)
    {
        $this->checkAuth();
        $request->validate([
            'name' => 'required|string|max:100',
            'role_id' => 'required|string|max:100',
            'role_en' => 'required|string|max:100',
            'bio_id' => 'nullable|string',
            'bio_en' => 'nullable|string',
            'image' => 'required|image|max:2048', // required as per instruction: no more URL inputs
            'order_weight' => 'required|integer',
        ]);

        $data = $request->except('image');
        $imagePath = $this->handleImageUpload($request, 'image', 'team');
        if ($imagePath) {
            $data['image'] = $imagePath;
        }

        TeamMember::create($data);
        return redirect()->back()->with('admin_success', 'Team member added successfully.');
    }

    public function updateTeam(Request $request, $id)
    {
        $this->checkAuth();
        $request->validate([
            'name' => 'required|string|max:100',
            'role_id' => 'required|string|max:100',
            'role_en' => 'required|string|max:100',
            'bio_id' => 'nullable|string',
            'bio_en' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
            'order_weight' => 'required|integer',
        ]);

        $member = TeamMember::findOrFail($id);
        $data = $request->except('image');

        $imagePath = $this->handleImageUpload($request, 'image', 'team');
        if ($imagePath) {
            if ($member->image && file_exists(storage_path('app/public/' . $member->image))) {
                @unlink(storage_path('app/public/' . $member->image));
            }
            $data['image'] = $imagePath;
        }

        $member->update($data);
        return redirect()->back()->with('admin_success', 'Team member updated.');
    }

    public function deleteTeam($id)
    {
        $this->checkAuth();
        $member = TeamMember::findOrFail($id);
        if ($member->image && file_exists(storage_path('app/public/' . $member->image))) {
            @unlink(storage_path('app/public/' . $member->image));
        }
        $member->delete();
        return redirect()->back()->with('admin_success', 'Team member deleted.');
    }

    /* ==========================================
       CONSERVATION AREAS CRUD
       ========================================== */

    public function addArea(Request $request)
    {
        $this->checkAuth();
        $request->validate([
            'health_status' => 'required|in:good,warning,critical',
            'biodiversity_index' => 'required|numeric|min:0|max:10',
            'carbon_stock' => 'required|numeric|min:0',
            'tourist_activity' => 'required|string',
            'recent_activity' => 'nullable|string',
            'location_name_id' => 'required|string',
            'location_name_en' => 'required|string',
            'description_id' => 'required|string',
            'description_en' => 'required|string',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'polygon_coords' => 'nullable|string', // JSON coordinate array e.g., [[lat, lon], ...]
            'image' => 'required|image|max:2048',
        ]);

        $data = $request->except('image');
        $imagePath = $this->handleImageUpload($request, 'image', 'hexes'); // keep 'hexes' folder or use 'areas'
        if ($imagePath) {
            $data['image'] = $imagePath;
        }

        ConservationArea::create($data);
        return redirect()->back()->with('admin_success', 'New conservation area added.');
    }

    public function updateArea(Request $request, $id)
    {
        $this->checkAuth();
        $request->validate([
            'health_status' => 'required|in:good,warning,critical',
            'biodiversity_index' => 'required|numeric|min:0|max:10',
            'carbon_stock' => 'required|numeric|min:0',
            'tourist_activity' => 'required|string',
            'recent_activity' => 'nullable|string',
            'location_name_id' => 'required|string',
            'location_name_en' => 'required|string',
            'description_id' => 'required|string',
            'description_en' => 'required|string',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'polygon_coords' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
        ]);

        $area = ConservationArea::findOrFail($id);
        $data = $request->except('image');

        $imagePath = $this->handleImageUpload($request, 'image', 'hexes');
        if ($imagePath) {
            if ($area->image && file_exists(storage_path('app/public/' . $area->image))) {
                @unlink(storage_path('app/public/' . $area->image));
            }
            $data['image'] = $imagePath;
        }

        $area->update($data);
        return redirect()->back()->with('admin_success', 'Conservation area updated.');
    }

    public function deleteArea($id)
    {
        $this->checkAuth();
        $area = ConservationArea::findOrFail($id);
        if ($area->image && file_exists(storage_path('app/public/' . $area->image))) {
            @unlink(storage_path('app/public/' . $area->image));
        }
        $area->delete();
        return redirect()->back()->with('admin_success', 'Conservation area deleted.');
    }

    /* ==========================================
       EXPERIENCES CRUD
       ========================================== */

    public function addPackage(Request $request)
    {
        $this->checkAuth();
        $request->validate([
            'title' => 'required|string',
            'category' => 'required|string',
            'description' => 'required|string',
            'price' => 'required|numeric',
            'duration' => 'required|string',
            'carbon_offset_estimate' => 'required|numeric',
            'image' => 'required|image|max:2048', // required as per instruction: no more URL inputs
        ]);

        $data = $request->except('image');
        $imagePath = $this->handleImageUpload($request, 'image', 'packages');
        if ($imagePath) {
            $data['image'] = $imagePath;
        }

        Experience::create($data);
        return redirect()->back()->with('admin_success', 'Package added successfully.');
    }

    public function updatePackage(Request $request, $id)
    {
        $this->checkAuth();
        $request->validate([
            'title' => 'required|string',
            'category' => 'required|string',
            'description' => 'required|string',
            'price' => 'required|numeric',
            'duration' => 'required|string',
            'carbon_offset_estimate' => 'required|numeric',
            'image' => 'nullable|image|max:2048',
        ]);

        $pkg = Experience::findOrFail($id);
        $data = $request->except('image');

        $imagePath = $this->handleImageUpload($request, 'image', 'packages');
        if ($imagePath) {
            if ($pkg->image && file_exists(storage_path('app/public/' . $pkg->image))) {
                @unlink(storage_path('app/public/' . $pkg->image));
            }
            $data['image'] = $imagePath;
        }

        $pkg->update($data);
        return redirect()->back()->with('admin_success', 'Package updated.');
    }

    public function deletePackage($id)
    {
        $this->checkAuth();
        $pkg = Experience::findOrFail($id);
        if ($pkg->image && file_exists(storage_path('app/public/' . $pkg->image))) {
            @unlink(storage_path('app/public/' . $pkg->image));
        }
        $pkg->delete();
        return redirect()->back()->with('admin_success', 'Package deleted.');
    }

    /* ==========================================
       ARTICLES CRUD
       ========================================== */

    public function addArticle(Request $request)
    {
        $this->checkAuth();
        $request->validate([
            'title' => 'required|string',
            'category' => 'required|string',
            'content' => 'required|string',
            'image' => 'required|image|max:2048', // required as per instruction: no more URL inputs
            'author' => 'required|string',
            'read_time' => 'required|string',
            'seo_keywords' => 'nullable|string',
        ]);

        $data = $request->except('image');
        $imagePath = $this->handleImageUpload($request, 'image', 'articles');
        if ($imagePath) {
            $data['image'] = $imagePath;
        }
        $data['slug'] = Str::slug($request->title);

        Article::create($data);
        return redirect()->back()->with('admin_success', 'Article added.');
    }

    public function updateArticle(Request $request, $id)
    {
        $this->checkAuth();
        $request->validate([
            'title' => 'required|string',
            'category' => 'required|string',
            'content' => 'required|string',
            'image' => 'nullable|image|max:2048',
            'author' => 'required|string',
            'read_time' => 'required|string',
            'seo_keywords' => 'nullable|string',
        ]);

        $art = Article::findOrFail($id);
        $data = $request->except('image');

        $imagePath = $this->handleImageUpload($request, 'image', 'articles');
        if ($imagePath) {
            if ($art->image && file_exists(storage_path('app/public/' . $art->image))) {
                @unlink(storage_path('app/public/' . $art->image));
            }
            $data['image'] = $imagePath;
        }
        $data['slug'] = Str::slug($request->title);

        $art->update($data);
        return redirect()->back()->with('admin_success', 'Article updated.');
    }

    public function deleteArticle($id)
    {
        $this->checkAuth();
        $art = Article::findOrFail($id);
        if ($art->image && file_exists(storage_path('app/public/' . $art->image))) {
            @unlink(storage_path('app/public/' . $art->image));
        }
        $art->delete();
        return redirect()->back()->with('admin_success', 'Article deleted.');
    }

    /* ==========================================
       MAP SPOTS CRUD
       ========================================== */

    public function addSpot(Request $request)
    {
        $this->checkAuth();
        $request->validate([
            'name' => 'required|string|max:150',
            'category' => 'required|in:homestay,dive_spot,port,mangrove,coral,umkm',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'description' => 'nullable|string',
            'health_status' => 'nullable|string|max:50',
            'biodiversity_info' => 'nullable|string|max:150',
            'image' => 'required|image|max:2048', // required as per instruction: no more URL inputs
        ]);

        $data = $request->except('image');
        $imagePath = $this->handleImageUpload($request, 'image', 'spots');
        if ($imagePath) {
            $data['image'] = $imagePath;
        }

        Spot::create($data);
        return redirect()->back()->with('admin_success', 'Map Spot added successfully.');
    }

    public function updateSpot(Request $request, $id)
    {
        $this->checkAuth();
        $request->validate([
            'name' => 'required|string|max:150',
            'category' => 'required|in:homestay,dive_spot,port,mangrove,coral,umkm',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'description' => 'nullable|string',
            'health_status' => 'nullable|string|max:50',
            'biodiversity_info' => 'nullable|string|max:150',
            'image' => 'nullable|image|max:2048',
        ]);

        $spot = Spot::findOrFail($id);
        $data = $request->except('image');

        $imagePath = $this->handleImageUpload($request, 'image', 'spots');
        if ($imagePath) {
            if ($spot->image && file_exists(storage_path('app/public/' . $spot->image))) {
                @unlink(storage_path('app/public/' . $spot->image));
            }
            $data['image'] = $imagePath;
        }

        $spot->update($data);
        return redirect()->back()->with('admin_success', 'Map Spot updated.');
    }

    public function deleteSpot($id)
    {
        $this->checkAuth();
        $spot = Spot::findOrFail($id);
        if ($spot->image && file_exists(storage_path('app/public/' . $spot->image))) {
            @unlink(storage_path('app/public/' . $spot->image));
        }
        $spot->delete();
        return redirect()->back()->with('admin_success', 'Map Spot deleted.');
    }

    /**
     * Check if admin session is active and user is an admin.
     */
    private function checkAuth()
    {
        if (!session('admin_logged_in')) {
            abort(403, 'Unauthorized access.');
        }

        $user = User::where('name', session('admin_user'))->first();
        if (!$user || $user->role !== 'admin') {
            session()->forget(['admin_logged_in', 'admin_user']);
            abort(403, 'Unauthorized access: Admin role required.');
        }
    }

    /**
     * Update dynamic homepage settings.
     */
    public function updateSettings(Request $request)
    {
        $this->checkAuth();

        $request->validate([
            'hero_title_id' => 'required|string',
            'hero_title_en' => 'required|string',
            'hero_desc_id' => 'required|string',
            'hero_desc_en' => 'required|string',
            'hero_youtube_id' => 'required|string',
            'story_title_id' => 'required|string',
            'story_title_en' => 'required|string',
            'story_desc_id' => 'required|string',
            'story_desc_en' => 'required|string',
            'story_image' => 'nullable|image|max:2048', // max 2MB

            'about_title_id' => 'required|string',
            'about_title_en' => 'required|string',
            'about_desc_id' => 'required|string',
            'about_desc_en' => 'required|string',
            'about_image' => 'nullable|image|max:2048', // max 2MB

            'conservation_title_id' => 'required|string',
            'conservation_title_en' => 'required|string',
            'conservation_desc_id' => 'required|string',
            'conservation_desc_en' => 'required|string',
            'conservation_image' => 'nullable|image|max:2048', // max 2MB

            'commerce_title_id' => 'required|string',
            'commerce_title_en' => 'required|string',
            'commerce_desc_id' => 'required|string',
            'commerce_desc_en' => 'required|string',
            'commerce_image' => 'nullable|image|max:2048', // max 2MB

            'gallery_title_id' => 'required|string',
            'gallery_title_en' => 'required|string',
            'gallery_desc_id' => 'required|string',
            'gallery_desc_en' => 'required|string',
            'gallery_image' => 'nullable|image|max:2048', // max 2MB
        ]);

        \App\Models\Setting::set('hero_title_id', $request->hero_title_id);
        \App\Models\Setting::set('hero_title_en', $request->hero_title_en);
        \App\Models\Setting::set('hero_desc_id', $request->hero_desc_id);
        \App\Models\Setting::set('hero_desc_en', $request->hero_desc_en);
        \App\Models\Setting::set('hero_youtube_id', $request->hero_youtube_id);
        \App\Models\Setting::set('story_title_id', $request->story_title_id);
        \App\Models\Setting::set('story_title_en', $request->story_title_en);
        \App\Models\Setting::set('story_desc_id', $request->story_desc_id);
        \App\Models\Setting::set('story_desc_en', $request->story_desc_en);

        \App\Models\Setting::set('about_title_id', $request->about_title_id);
        \App\Models\Setting::set('about_title_en', $request->about_title_en);
        \App\Models\Setting::set('about_desc_id', $request->about_desc_id);
        \App\Models\Setting::set('about_desc_en', $request->about_desc_en);

        \App\Models\Setting::set('conservation_title_id', $request->conservation_title_id);
        \App\Models\Setting::set('conservation_title_en', $request->conservation_title_en);
        \App\Models\Setting::set('conservation_desc_id', $request->conservation_desc_id);
        \App\Models\Setting::set('conservation_desc_en', $request->conservation_desc_en);

        \App\Models\Setting::set('commerce_title_id', $request->commerce_title_id);
        \App\Models\Setting::set('commerce_title_en', $request->commerce_title_en);
        \App\Models\Setting::set('commerce_desc_id', $request->commerce_desc_id);
        \App\Models\Setting::set('commerce_desc_en', $request->commerce_desc_en);

        \App\Models\Setting::set('gallery_title_id', $request->gallery_title_id);
        \App\Models\Setting::set('gallery_title_en', $request->gallery_title_en);
        \App\Models\Setting::set('gallery_desc_id', $request->gallery_desc_id);
        \App\Models\Setting::set('gallery_desc_en', $request->gallery_desc_en);

        // Upload and scale image helpers
        $images = ['story_image', 'about_image', 'conservation_image', 'commerce_image', 'gallery_image'];
        foreach ($images as $imgKey) {
            if ($request->hasFile($imgKey)) {
                $file = $request->file($imgKey);
                $filename = $imgKey . '_' . time() . '.jpg';
                $destinationFolder = storage_path('app/public/settings');
                $destinationPath = $destinationFolder . '/' . $filename;

                $oldImage = \App\Models\Setting::get($imgKey, '');
                if ($oldImage && file_exists(storage_path('app/public/' . $oldImage))) {
                    @unlink(storage_path('app/public/' . $oldImage));
                }

                $scaled = $this->scaleAndSaveImage($file, $destinationPath, 1200, 1200, 80);

                if ($scaled) {
                    \App\Models\Setting::set($imgKey, 'settings/' . $filename);
                } else {
                    $file->storeAs('public/settings', $filename);
                    \App\Models\Setting::set($imgKey, 'settings/' . $filename);
                }
            }
        }

        return redirect()->back()->with('admin_success', 'Page settings updated successfully.');
    }

    /**
     * Scale and save image using GD.
     */
    private function scaleAndSaveImage($uploadedFile, $destinationPath, $maxWidth = 1200, $maxHeight = 1200, $quality = 80)
    {
        list($width, $height, $type) = getimagesize($uploadedFile->getRealPath());

        $ratio = $width / $height;
        if ($width > $maxWidth || $height > $maxHeight) {
            if ($ratio > 1) {
                $newWidth = $maxWidth;
                $newHeight = $maxWidth / $ratio;
            } else {
                $newHeight = $maxHeight;
                $newWidth = $maxHeight * $ratio;
            }
        } else {
            $newWidth = $width;
            $newHeight = $height;
        }

        $dst = imagecreatetruecolor($newWidth, $newHeight);

        switch ($type) {
            case IMAGETYPE_JPEG:
                $src = imagecreatefromjpeg($uploadedFile->getRealPath());
                break;
            case IMAGETYPE_PNG:
                $src = imagecreatefrompng($uploadedFile->getRealPath());
                imagealphablending($dst, false);
                imagesavealpha($dst, true);
                break;
            case IMAGETYPE_WEBP:
                $src = imagecreatefromwebp($uploadedFile->getRealPath());
                break;
            case IMAGETYPE_GIF:
                $src = imagecreatefromgif($uploadedFile->getRealPath());
                break;
            default:
                return false;
        }

        imagecopyresampled($dst, $src, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);

        $dir = dirname($destinationPath);
        if (!file_exists($dir)) {
            mkdir($dir, 0755, true);
        }

        $result = imagejpeg($dst, $destinationPath, $quality);

        imagedestroy($src);
        imagedestroy($dst);

        return $result;
    }

    /* ==========================================
       PHOTO GALLERY CRUD
       ========================================== */

    public function addGalleryItem(Request $request)
    {
        $this->checkAuth();
        $request->validate([
            'title_id' => 'required|string|max:255',
            'title_en' => 'required|string|max:255',
            'description_id' => 'nullable|string',
            'description_en' => 'nullable|string',
            'image' => 'required|image|max:2048',
        ]);

        $data = $request->except('image');
        $imagePath = $this->handleImageUpload($request, 'image', 'gallery');
        if ($imagePath) {
            $data['image'] = $imagePath;
        }

        \App\Models\GalleryItem::create($data);
        return redirect()->back()->with('admin_success', 'New gallery photo added.');
    }

    public function updateGalleryItem(Request $request, $id)
    {
        $this->checkAuth();
        $request->validate([
            'title_id' => 'required|string|max:255',
            'title_en' => 'required|string|max:255',
            'description_id' => 'nullable|string',
            'description_en' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
        ]);

        $item = \App\Models\GalleryItem::findOrFail($id);
        $data = $request->except('image');

        $imagePath = $this->handleImageUpload($request, 'image', 'gallery');
        if ($imagePath) {
            if ($item->image && file_exists(storage_path('app/public/' . $item->image))) {
                @unlink(storage_path('app/public/' . $item->image));
            }
            $data['image'] = $imagePath;
        }

        $item->update($data);
        return redirect()->back()->with('admin_success', 'Gallery photo updated.');
    }

    public function deleteGalleryItem($id)
    {
        $this->checkAuth();
        $item = \App\Models\GalleryItem::findOrFail($id);
        if ($item->image && file_exists(storage_path('app/public/' . $item->image))) {
            @unlink(storage_path('app/public/' . $item->image));
        }
        $item->delete();
        return redirect()->back()->with('admin_success', 'Gallery photo deleted.');
    }

    /* ==========================================
       UMKM PRODUCT CRUD
       ========================================== */

    public function addProduct(Request $request)
    {
        $this->checkAuth();
        $request->validate([
            'name' => 'required|string|max:255',
            'merchant_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'phone_number' => 'required|string|max:50',
            'image' => 'required|image|max:2048',
        ]);

        $data = $request->except('image');
        $imagePath = $this->handleImageUpload($request, 'image', 'products');
        if ($imagePath) {
            $data['image'] = $imagePath;
        }

        \App\Models\Product::create($data);
        return redirect()->back()->with('admin_success', 'New product added successfully.');
    }

    public function updateProduct(Request $request, $id)
    {
        $this->checkAuth();
        $request->validate([
            'name' => 'required|string|max:255',
            'merchant_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'phone_number' => 'required|string|max:50',
            'image' => 'nullable|image|max:2048',
        ]);

        $product = \App\Models\Product::findOrFail($id);
        $data = $request->except('image');

        $imagePath = $this->handleImageUpload($request, 'image', 'products');
        if ($imagePath) {
            if ($product->image && file_exists(storage_path('app/public/' . $product->image))) {
                @unlink(storage_path('app/public/' . $product->image));
            }
            $data['image'] = $imagePath;
        }

        $product->update($data);
        return redirect()->back()->with('admin_success', 'Product updated successfully.');
    }

    public function deleteProduct($id)
    {
        $this->checkAuth();
        $product = \App\Models\Product::findOrFail($id);
        if ($product->image && file_exists(storage_path('app/public/' . $product->image))) {
            @unlink(storage_path('app/public/' . $product->image));
        }
        $product->delete();
        return redirect()->back()->with('admin_success', 'Product deleted successfully.');
    }

    /**
     * Approve traveler booking certificate.
     */
    public function approveCertificate($id)
    {
        $this->checkAuth();

        $booking = \App\Models\Booking::findOrFail($id);
        $booking->certificate_status = 'approved';
        // Rebranding from CERT-OS- to CERT-DD- (Dayan Dive)
        $booking->certificate_code = 'CERT-DD-' . strtoupper(substr(md5($booking->id . $booking->guest_email . time()), 0, 8));
        $booking->save();

        return redirect()->back()->with('admin_success', 'Certificate approved and issued code: ' . $booking->certificate_code);
    }
}
