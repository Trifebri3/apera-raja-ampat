<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\TeamMember;
use App\Models\ConservationArea;
use App\Models\Experience;
use App\Models\Article;
use App\Models\Spot;
use App\Models\Resort;
use App\Models\DiveSite;
use App\Models\Activity;
use App\Models\PageView;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    /**
     * Display Login page or dedicated Admin Section page.
     */
    public function index(Request $request, $section = null)
    {
        if (session('admin_logged_in')) {
            $this->checkAuth();

            $allowedSections = ['analytics', 'bookings', 'resorts', 'divesites', 'activities', 'packages', 'products', 'conservation', 'spots', 'gallery', 'team', 'articles', 'homepage', 'guide'];
            if (!$section && $request->filled('tab')) {
                $section = str_replace('tab-', '', $request->query('tab'));
            }
            $activeSection = in_array($section, $allowedSections) ? $section : 'analytics';
            $activeTab = 'tab-' . $activeSection;

            // Paginated items to save space and avoid N+1 queries
            $team = TeamMember::orderBy('order_weight')->paginate(5, ['*'], 'team_page')->appends(['tab' => 'tab-team'] + request()->except('tab'));
            $areas = ConservationArea::orderBy('id', 'desc')->paginate(5, ['*'], 'hex_page')->appends(['tab' => 'tab-conservation'] + request()->except('tab'));
            $packages = Experience::paginate(5, ['*'], 'package_page')->appends(['tab' => 'tab-packages'] + request()->except('tab'));
            $articles = Article::paginate(5, ['*'], 'article_page')->appends(['tab' => 'tab-articles'] + request()->except('tab'));
            $spots = Spot::orderBy('id', 'desc')->paginate(5, ['*'], 'spot_page')->appends(['tab' => 'tab-spots'] + request()->except('tab'));
            $bookings = \App\Models\Booking::with('experience')->orderBy('created_at', 'desc')->paginate(5, ['*'], 'booking_page')->appends(['tab' => 'tab-bookings'] + request()->except('tab'));
            $gallery = \App\Models\GalleryItem::orderBy('id', 'desc')->paginate(5, ['*'], 'gallery_page')->appends(['tab' => 'tab-gallery'] + request()->except('tab'));
            $products = \App\Models\Product::orderBy('id', 'desc')->paginate(5, ['*'], 'product_page')->appends(['tab' => 'tab-products'] + request()->except('tab'));
            $resorts = Resort::orderBy('order_weight')->orderBy('id')->paginate(5, ['*'], 'resort_page')->appends(['tab' => 'tab-resorts'] + request()->except('tab'));
            $diveSites = DiveSite::orderBy('order_weight')->orderBy('id')->paginate(6, ['*'], 'divesite_page')->appends(['tab' => 'tab-divesites'] + request()->except('tab'));
            $activities = Activity::orderBy('order_weight')->orderBy('id')->paginate(6, ['*'], 'activity_page')->appends(['tab' => 'tab-activities'] + request()->except('tab'));

            $analytics = $this->buildAnalyticsData();
            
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

                'resorts_title_id' => \App\Models\Setting::get('resorts_title_id', 'PENGINAPAN & PONDOK PULAU'),
                'resorts_title_en' => \App\Models\Setting::get('resorts_title_en', 'RESORTS & ISLAND COTTAGES'),
                'resorts_desc_id' => \App\Models\Setting::get('resorts_desc_id', 'Pondok kayu tradisional atas air dan saung pantai pasir putih dengan tenaga surya 24 jam.'),
                'resorts_desc_en' => \App\Models\Setting::get('resorts_desc_en', 'Handcrafted overwater wooden bungalows and beachfront saungs powered by clean solar energy.'),
                'resorts_image' => \App\Models\Setting::get('resorts_image', ''),

                'diving_title_id' => \App\Models\Setting::get('diving_title_id', 'TITIK SELAM & EKSPEDISI MENYELAM'),
                'diving_title_en' => \App\Models\Setting::get('diving_title_en', 'DIVING EXPEDITIONS & DIVE SITES'),
                'diving_desc_id' => \App\Models\Setting::get('diving_desc_id', 'Selami episentrum keanekaragaman hayati terumbu karang terkaya di dunia bersama divemaster lokal Papua.'),
                'diving_desc_en' => \App\Models\Setting::get('diving_desc_en', 'Immerse yourself in the global epicenter of marine biodiversity with indigenous Papuan divemasters.'),
                'diving_image' => \App\Models\Setting::get('diving_image', ''),

                'activities_title_id' => \App\Models\Setting::get('activities_title_id', 'AKTIVITAS, KONSERVASI & BUDAYA'),
                'activities_title_en' => \App\Models\Setting::get('activities_title_en', 'ACTIVITIES, CONSERVATION & CULTURE'),
                'activities_desc_id' => \App\Models\Setting::get('activities_desc_id', 'Aksi restorasi terumbu karang, pengamatan Cendrawasih Merah, anyaman Noken, dan safari laut.'),
                'activities_desc_en' => \App\Models\Setting::get('activities_desc_en', 'Hands-on coral restoration, wild bird-of-paradise treks, Noken weaving, and karst boat safaris.'),
                'activities_image' => \App\Models\Setting::get('activities_image', ''),

                'site_whatsapp' => \App\Models\Setting::get('site_whatsapp', '+62 812-4012-4494'),
                'site_email' => \App\Models\Setting::get('site_email', 'hello@dayandive.com'),
                'site_tagline' => \App\Models\Setting::get('site_tagline', 'Rooted in the Islands. Connected to the Ocean.'),
            ];

            return view('admin.dashboard', compact('team', 'areas', 'packages', 'articles', 'spots', 'bookings', 'gallery', 'products', 'resorts', 'diveSites', 'activities', 'analytics', 'settings', 'activeSection', 'activeTab'));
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
     * Helper to handle file uploads, scale proportionally, and compress to lightweight WebP (fallback JPEG).
     */
    private function handleImageUpload(Request $request, $fieldName, $folderName, $maxWidth = 1200, $maxHeight = 1200, $quality = 78)
    {
        if ($request->hasFile($fieldName)) {
            $request->validate([
                $fieldName => 'image|max:10240', // Accept up to 10MB raw phone/camera photo, auto-compressed to ~60-150KB WebP
            ]);

            $file = $request->file($fieldName);
            $useWebp = function_exists('imagewebp');
            $ext = $useWebp ? 'webp' : 'jpg';
            $filename = uniqid($folderName . '_') . '.' . $ext;
            $destinationFolder = storage_path('app/public/' . $folderName);
            $destinationPath = $destinationFolder . '/' . $filename;

            $scaled = $this->scaleAndSaveImage($file, $destinationPath, $maxWidth, $maxHeight, $quality);

            if ($scaled) {
                return $folderName . '/' . $filename;
            } else {
                $fallbackName = uniqid($folderName . '_') . '.' . ($file->getClientOriginalExtension() ?: 'jpg');
                $file->storeAs('public/' . $folderName, $fallbackName);
                return $folderName . '/' . $fallbackName;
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
            'image' => 'required|image|max:10240', // required as per instruction: no more URL inputs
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
            'image' => 'nullable|image|max:10240',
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
            'image' => 'required|image|max:10240',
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
            'image' => 'nullable|image|max:10240',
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
            'image' => 'required|image|max:10240', // required as per instruction: no more URL inputs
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
            'image' => 'nullable|image|max:10240',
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
            'image' => 'required|image|max:10240', // required as per instruction: no more URL inputs
            'author' => 'required|string',
            'read_time' => 'required|string',
            'seo_keywords' => 'nullable|string',
        ]);

        $data = $request->except('image');
        $imagePath = $this->handleImageUpload($request, 'image', 'articles');
        if ($imagePath) {
            $data['image'] = $imagePath;
        }
        $baseSlug = Str::slug($request->title) ?: 'artikel-' . time();
        $slug = $baseSlug;
        $counter = 2;
        while (Article::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $counter++;
        }
        $data['slug'] = $slug;

        Article::create($data);
        return redirect()->route('admin', ['tab' => 'tab-articles'])->with('admin_success', 'Article added.');
    }

    public function updateArticle(Request $request, $id)
    {
        $this->checkAuth();
        $request->validate([
            'title' => 'required|string',
            'category' => 'required|string',
            'content' => 'required|string',
            'image' => 'nullable|image|max:10240',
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
        $baseSlug = Str::slug($request->title) ?: 'artikel-' . $art->id;
        $slug = $baseSlug;
        $counter = 2;
        while (Article::where('slug', $slug)->where('id', '!=', $art->id)->exists()) {
            $slug = $baseSlug . '-' . $counter++;
        }
        $data['slug'] = $slug;

        $art->update($data);
        return redirect()->route('admin', ['tab' => 'tab-articles'])->with('admin_success', 'Article updated.');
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
            'image' => 'required|image|max:10240', // required as per instruction: no more URL inputs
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
            'image' => 'nullable|image|max:10240',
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
            if (request()->expectsJson() || request()->is('admin/api/*')) {
                abort(403, 'Unauthorized access.');
            }
            redirect()->route('admin')->withErrors(['login_error' => 'Sesi admin berakhir. Silakan login kembali.'])->send();
            exit;
        }

        $user = User::where('name', session('admin_user'))->first();
        if (!$user || $user->role !== 'admin') {
            session()->forget(['admin_logged_in', 'admin_user']);
            if (request()->expectsJson() || request()->is('admin/api/*')) {
                abort(403, 'Unauthorized access: Admin role required.');
            }
            redirect()->route('admin')->withErrors(['login_error' => 'Akses ditolak. Hanya akun Admin yang diizinkan.'])->send();
            exit;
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
            'story_image' => 'nullable|image|max:10240', // max 2MB

            'about_title_id' => 'required|string',
            'about_title_en' => 'required|string',
            'about_desc_id' => 'required|string',
            'about_desc_en' => 'required|string',
            'about_image' => 'nullable|image|max:10240', // max 2MB

            'conservation_title_id' => 'required|string',
            'conservation_title_en' => 'required|string',
            'conservation_desc_id' => 'required|string',
            'conservation_desc_en' => 'required|string',
            'conservation_image' => 'nullable|image|max:10240', // max 2MB

            'commerce_title_id' => 'required|string',
            'commerce_title_en' => 'required|string',
            'commerce_desc_id' => 'required|string',
            'commerce_desc_en' => 'required|string',
            'commerce_image' => 'nullable|image|max:10240', // max 2MB

            'gallery_title_id' => 'required|string',
            'gallery_title_en' => 'required|string',
            'gallery_desc_id' => 'required|string',
            'gallery_desc_en' => 'required|string',
            'gallery_image' => 'nullable|image|max:10240', // max 2MB

            'resorts_title_id' => 'nullable|string',
            'resorts_title_en' => 'nullable|string',
            'resorts_desc_id' => 'nullable|string',
            'resorts_desc_en' => 'nullable|string',
            'resorts_image' => 'nullable|image|max:10240',

            'diving_title_id' => 'nullable|string',
            'diving_title_en' => 'nullable|string',
            'diving_desc_id' => 'nullable|string',
            'diving_desc_en' => 'nullable|string',
            'diving_image' => 'nullable|image|max:10240',

            'activities_title_id' => 'nullable|string',
            'activities_title_en' => 'nullable|string',
            'activities_desc_id' => 'nullable|string',
            'activities_desc_en' => 'nullable|string',
            'activities_image' => 'nullable|image|max:10240',

            'site_whatsapp' => 'nullable|string|max:50',
            'site_email' => 'nullable|email|max:120',
            'site_tagline' => 'nullable|string|max:255',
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

        foreach ([
            'resorts_title_id', 'resorts_title_en', 'resorts_desc_id', 'resorts_desc_en',
            'diving_title_id', 'diving_title_en', 'diving_desc_id', 'diving_desc_en',
            'activities_title_id', 'activities_title_en', 'activities_desc_id', 'activities_desc_en',
            'site_whatsapp', 'site_email', 'site_tagline',
        ] as $optKey) {
            if ($request->filled($optKey)) {
                \App\Models\Setting::set($optKey, $request->input($optKey));
            }
        }

        // Upload, scale & compress all page banner images to lightweight WebP
        $images = ['story_image', 'about_image', 'conservation_image', 'commerce_image', 'gallery_image', 'resorts_image', 'diving_image', 'activities_image'];
        foreach ($images as $imgKey) {
            if ($request->hasFile($imgKey)) {
                $file = $request->file($imgKey);
                $ext = function_exists('imagewebp') ? 'webp' : 'jpg';
                $filename = $imgKey . '_' . time() . '.' . $ext;
                $destinationFolder = storage_path('app/public/settings');
                $destinationPath = $destinationFolder . '/' . $filename;

                $oldImage = \App\Models\Setting::get($imgKey, '');
                if ($oldImage && !str_starts_with($oldImage, 'http') && file_exists(storage_path('app/public/' . $oldImage))) {
                    @unlink(storage_path('app/public/' . $oldImage));
                }

                $scaled = $this->scaleAndSaveImage($file, $destinationPath, 1600, 900, 78);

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
    private function scaleAndSaveImage($uploadedFile, $destinationPath, $maxWidth = 1200, $maxHeight = 1200, $quality = 78)
    {
        $realPath = $uploadedFile->getRealPath();
        $info = @getimagesize($realPath);
        if (!$info) {
            return false;
        }
        list($width, $height, $type) = $info;

        switch ($type) {
            case IMAGETYPE_JPEG:
                $src = @imagecreatefromjpeg($realPath);
                // Fix EXIF orientation for mobile camera photos
                if ($src && function_exists('exif_read_data')) {
                    $exif = @exif_read_data($realPath);
                    $orientation = $exif['Orientation'] ?? 1;
                    if ($orientation === 3) {
                        $src = imagerotate($src, 180, 0);
                    } elseif ($orientation === 6) {
                        $src = imagerotate($src, -90, 0);
                        [$width, $height] = [$height, $width];
                    } elseif ($orientation === 8) {
                        $src = imagerotate($src, 90, 0);
                        [$width, $height] = [$height, $width];
                    }
                }
                break;
            case IMAGETYPE_PNG:
                $src = @imagecreatefrompng($realPath);
                break;
            case IMAGETYPE_WEBP:
                $src = function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($realPath) : false;
                break;
            case IMAGETYPE_GIF:
                $src = @imagecreatefromgif($realPath);
                break;
            default:
                return false;
        }

        if (!$src) {
            return false;
        }

        $ratio = $width / max(1, $height);
        if ($width > $maxWidth || $height > $maxHeight) {
            if ($ratio > 1) {
                $newWidth = (int) $maxWidth;
                $newHeight = (int) max(1, round($maxWidth / $ratio));
            } else {
                $newHeight = (int) $maxHeight;
                $newWidth = (int) max(1, round($maxHeight * $ratio));
            }
        } else {
            $newWidth = (int) $width;
            $newHeight = (int) $height;
        }

        $dst = imagecreatetruecolor($newWidth, $newHeight);
        imagealphablending($dst, false);
        imagesavealpha($dst, true);
        $transparent = imagecolorallocatealpha($dst, 255, 255, 255, 127);
        imagefilledrectangle($dst, 0, 0, $newWidth, $newHeight, $transparent);

        imagecopyresampled($dst, $src, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);

        $dir = dirname($destinationPath);
        if (!file_exists($dir)) {
            mkdir($dir, 0755, true);
        }

        $isWebpTarget = str_ends_with(strtolower($destinationPath), '.webp') && function_exists('imagewebp');
        if ($isWebpTarget) {
            $result = imagewebp($dst, $destinationPath, $quality);
        } else {
            $result = imagejpeg($dst, $destinationPath, $quality);
        }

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
            'image' => 'required|image|max:10240',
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
            'image' => 'nullable|image|max:10240',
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
            'image' => 'required|image|max:10240',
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
            'image' => 'nullable|image|max:10240',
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

    /* ==========================================
       REAL-TIME ANALYTICS ENGINE
       ========================================== */

    private function buildAnalyticsData(): array
    {
        $since14d = Carbon::now()->subDays(13)->startOfDay();

        $totalViews14d = PageView::where('visited_at', '>=', $since14d)->count();
        $uniqueVisitors14d = PageView::where('visited_at', '>=', $since14d)->distinct('ip_hash')->count('ip_hash');
        $todayViews = PageView::whereDate('visited_at', Carbon::today())->count();
        $totalAllTimeViews = PageView::count();

        // Daily trend for last 14 days
        $dailyLabels = [];
        $dailyViews = [];
        $dailyUniques = [];
        for ($i = 13; $i >= 0; $i--) {
            $d = Carbon::now()->subDays($i);
            $dailyLabels[] = $d->format('d M');
            $dailyViews[] = PageView::whereDate('visited_at', $d)->count();
            $dailyUniques[] = PageView::whereDate('visited_at', $d)->distinct('ip_hash')->count('ip_hash');
        }

        // Top pages
        $topPagesRows = PageView::select('page_name', 'path', DB::raw('COUNT(*) as views'))
            ->where('visited_at', '>=', $since14d)
            ->groupBy('page_name', 'path')
            ->orderByDesc('views')
            ->limit(8)
            ->get();

        // Device breakdown
        $devices = PageView::select('device_type', DB::raw('COUNT(*) as total'))
            ->where('visited_at', '>=', $since14d)
            ->groupBy('device_type')
            ->pluck('total', 'device_type')
            ->toArray();

        // Locale breakdown
        $locales = PageView::select('locale', DB::raw('COUNT(*) as total'))
            ->where('visited_at', '>=', $since14d)
            ->groupBy('locale')
            ->pluck('total', 'locale')
            ->toArray();

        // Bookings & Revenue
        $totalBookings = \App\Models\Booking::count();
        $totalRevenue = (float) \App\Models\Booking::sum('total_price');
        $totalParticipants = (int) \App\Models\Booking::sum('participants');
        $pendingCertificates = \App\Models\Booking::where('certificate_status', '!=', 'approved')->count();
        $approvedCertificates = \App\Models\Booking::where('certificate_status', 'approved')->count();

        $revenueByExperience = \App\Models\Booking::join('experiences', 'bookings.experience_id', '=', 'experiences.id')
            ->select('experiences.title', DB::raw('SUM(bookings.total_price) as revenue'), DB::raw('COUNT(bookings.id) as count'))
            ->groupBy('experiences.title')
            ->orderByDesc('revenue')
            ->limit(6)
            ->get();

        $recentBookings = \App\Models\Booking::with('experience')->latest()->limit(5)->get();

        // Conservation & Ecological Impact
        $totalCarbonStock = (float) ConservationArea::sum('carbon_stock');
        $totalBookingOffset = (float) \App\Models\Booking::sum('carbon_offset_amount');
        $avgBiodiversity = round((float) (ConservationArea::avg('biodiversity_index') ?? 0), 2);
        $zoneHealth = [
            'good' => ConservationArea::where('health_status', 'good')->count(),
            'warning' => ConservationArea::where('health_status', 'warning')->count(),
            'critical' => ConservationArea::where('health_status', 'critical')->count(),
        ];

        // Dynamic Content Inventory
        $inventory = [
            'resorts' => Resort::count(),
            'dive_sites' => DiveSite::count(),
            'activities' => Activity::count(),
            'experiences' => Experience::count(),
            'products' => \App\Models\Product::count(),
            'articles' => Article::count(),
            'spots' => Spot::count(),
            'conservation_areas' => ConservationArea::count(),
            'team' => TeamMember::count(),
            'gallery' => \App\Models\GalleryItem::count(),
        ];

        return [
            'traffic' => [
                'total_views_14d' => $totalViews14d,
                'unique_visitors_14d' => $uniqueVisitors14d,
                'today_views' => $todayViews,
                'all_time_views' => $totalAllTimeViews,
                'daily_labels' => $dailyLabels,
                'daily_views' => $dailyViews,
                'daily_uniques' => $dailyUniques,
                'top_pages' => $topPagesRows,
                'devices' => [
                    'desktop' => $devices['desktop'] ?? 0,
                    'mobile' => $devices['mobile'] ?? 0,
                    'tablet' => $devices['tablet'] ?? 0,
                ],
                'locales' => [
                    'id' => $locales['id'] ?? 0,
                    'en' => $locales['en'] ?? 0,
                ],
            ],
            'bookings' => [
                'total' => $totalBookings,
                'revenue' => $totalRevenue,
                'participants' => $totalParticipants,
                'pending_certificates' => $pendingCertificates,
                'approved_certificates' => $approvedCertificates,
                'revenue_by_experience' => $revenueByExperience,
                'recent' => $recentBookings,
            ],
            'conservation' => [
                'carbon_stock' => $totalCarbonStock,
                'booking_offset' => $totalBookingOffset,
                'avg_biodiversity' => $avgBiodiversity,
                'zone_health' => $zoneHealth,
            ],
            'inventory' => $inventory,
            'generated_at' => now()->format('d M Y, H:i:s'),
        ];
    }

    public function analyticsJson()
    {
        $this->checkAuth();
        return response()->json($this->buildAnalyticsData());
    }

    /**
     * Handle direct photo uploads from the Rich Text Editor (Quill.js).
     * Allows unlimited inline photos inside Articles, Resorts, Dive Sites, Activities, etc.
     */
    public function uploadEditorImage(Request $request)
    {
        $this->checkAuth();
        $request->validate([
            'image' => 'required|image|max:10240', // accept up to 10MB raw photo, auto-scaled & compressed to WebP
        ]);

        $file = $request->file('image');
        $ext = function_exists('imagewebp') ? 'webp' : 'jpg';
        $filename = 'editor_' . uniqid() . '.' . $ext;
        $destinationFolder = storage_path('app/public/editor_uploads');
        if (!file_exists($destinationFolder)) {
            mkdir($destinationFolder, 0755, true);
        }
        $destinationPath = $destinationFolder . '/' . $filename;

        $scaled = $this->scaleAndSaveImage($file, $destinationPath, 1280, 1280, 78);
        if (!$scaled) {
            $file->storeAs('public/editor_uploads', $filename);
        }

        return response()->json([
            'url' => asset('storage/editor_uploads/' . $filename),
        ]);
    }

    /* ==========================================
       DYNAMIC RESORTS CRUD
       ========================================== */

    public function addResort(Request $request)
    {
        $this->checkAuth();
        $request->validate([
            'name_id' => 'required|string|max:255',
            'name_en' => 'required|string|max:255',
            'badge_id' => 'nullable|string|max:120',
            'badge_en' => 'nullable|string|max:120',
            'description_id' => 'required|string',
            'description_en' => 'required|string',
            'price_per_night' => 'required|numeric|min:0',
            'capacity' => 'required|string|max:60',
            'size_sqm' => 'required|string|max:40',
            'view_type' => 'required|string|max:100',
            'amenities' => 'nullable|string',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'order_weight' => 'nullable|integer',
            'image' => 'nullable|image|max:10240',
        ]);

        $data = $request->except('image');
        $data['order_weight'] = $data['order_weight'] ?? 0;
        $imagePath = $this->handleImageUpload($request, 'image', 'resorts');
        if ($imagePath) {
            $data['image'] = $imagePath;
        }

        Resort::create($data);
        return redirect()->route('admin', ['tab' => 'tab-resorts'])->with('admin_success', 'Resort / cottage added successfully.');
    }

    public function updateResort(Request $request, $id)
    {
        $this->checkAuth();
        $request->validate([
            'name_id' => 'required|string|max:255',
            'name_en' => 'required|string|max:255',
            'badge_id' => 'nullable|string|max:120',
            'badge_en' => 'nullable|string|max:120',
            'description_id' => 'required|string',
            'description_en' => 'required|string',
            'price_per_night' => 'required|numeric|min:0',
            'capacity' => 'required|string|max:60',
            'size_sqm' => 'required|string|max:40',
            'view_type' => 'required|string|max:100',
            'amenities' => 'nullable|string',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'order_weight' => 'nullable|integer',
            'image' => 'nullable|image|max:10240',
        ]);

        $resort = Resort::findOrFail($id);
        $data = $request->except('image');
        $imagePath = $this->handleImageUpload($request, 'image', 'resorts');
        if ($imagePath) {
            if ($resort->image && !str_starts_with($resort->image, 'http') && file_exists(storage_path('app/public/' . $resort->image))) {
                @unlink(storage_path('app/public/' . $resort->image));
            }
            $data['image'] = $imagePath;
        }

        $resort->update($data);
        return redirect()->route('admin', ['tab' => 'tab-resorts'])->with('admin_success', 'Resort updated successfully.');
    }

    public function deleteResort($id)
    {
        $this->checkAuth();
        $resort = Resort::findOrFail($id);
        if ($resort->image && !str_starts_with($resort->image, 'http') && file_exists(storage_path('app/public/' . $resort->image))) {
            @unlink(storage_path('app/public/' . $resort->image));
        }
        $resort->delete();
        return redirect()->route('admin', ['tab' => 'tab-resorts'])->with('admin_success', 'Resort deleted.');
    }

    /* ==========================================
       DYNAMIC DIVE SITES CRUD
       ========================================== */

    public function addDiveSite(Request $request)
    {
        $this->checkAuth();
        $request->validate([
            'code' => 'required|string|max:20',
            'name_id' => 'required|string|max:255',
            'name_en' => 'required|string|max:255',
            'description_id' => 'required|string',
            'description_en' => 'required|string',
            'depth_range' => 'required|string|max:50',
            'current_level' => 'required|string|max:50',
            'visibility' => 'required|string|max:50',
            'difficulty' => 'required|string|max:50',
            'highlights_id' => 'nullable|string',
            'highlights_en' => 'nullable|string',
            'sop_notes_id' => 'nullable|string',
            'sop_notes_en' => 'nullable|string',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'order_weight' => 'nullable|integer',
            'image' => 'nullable|image|max:10240',
        ]);

        $data = $request->except('image');
        $data['order_weight'] = $data['order_weight'] ?? 0;
        $imagePath = $this->handleImageUpload($request, 'image', 'divesites');
        if ($imagePath) {
            $data['image'] = $imagePath;
        }

        DiveSite::create($data);
        return redirect()->route('admin', ['tab' => 'tab-divesites'])->with('admin_success', 'Dive site added successfully.');
    }

    public function updateDiveSite(Request $request, $id)
    {
        $this->checkAuth();
        $request->validate([
            'code' => 'required|string|max:20',
            'name_id' => 'required|string|max:255',
            'name_en' => 'required|string|max:255',
            'description_id' => 'required|string',
            'description_en' => 'required|string',
            'depth_range' => 'required|string|max:50',
            'current_level' => 'required|string|max:50',
            'visibility' => 'required|string|max:50',
            'difficulty' => 'required|string|max:50',
            'highlights_id' => 'nullable|string',
            'highlights_en' => 'nullable|string',
            'sop_notes_id' => 'nullable|string',
            'sop_notes_en' => 'nullable|string',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'order_weight' => 'nullable|integer',
            'image' => 'nullable|image|max:10240',
        ]);

        $site = DiveSite::findOrFail($id);
        $data = $request->except('image');
        $imagePath = $this->handleImageUpload($request, 'image', 'divesites');
        if ($imagePath) {
            if ($site->image && !str_starts_with($site->image, 'http') && file_exists(storage_path('app/public/' . $site->image))) {
                @unlink(storage_path('app/public/' . $site->image));
            }
            $data['image'] = $imagePath;
        }

        $site->update($data);
        return redirect()->route('admin', ['tab' => 'tab-divesites'])->with('admin_success', 'Dive site updated successfully.');
    }

    public function deleteDiveSite($id)
    {
        $this->checkAuth();
        $site = DiveSite::findOrFail($id);
        if ($site->image && !str_starts_with($site->image, 'http') && file_exists(storage_path('app/public/' . $site->image))) {
            @unlink(storage_path('app/public/' . $site->image));
        }
        $site->delete();
        return redirect()->route('admin', ['tab' => 'tab-divesites'])->with('admin_success', 'Dive site deleted.');
    }

    /* ==========================================
       DYNAMIC ACTIVITIES CRUD
       ========================================== */

    public function addActivity(Request $request)
    {
        $this->checkAuth();
        $request->validate([
            'pillar' => 'required|in:conservation,birdwatching,culture,safari',
            'title_id' => 'required|string|max:255',
            'title_en' => 'required|string|max:255',
            'subtitle_id' => 'nullable|string|max:150',
            'subtitle_en' => 'nullable|string|max:150',
            'description_id' => 'required|string',
            'description_en' => 'required|string',
            'duration' => 'required|string|max:60',
            'best_time' => 'nullable|string|max:60',
            'price' => 'required|numeric|min:0',
            'impact_note_id' => 'nullable|string|max:255',
            'impact_note_en' => 'nullable|string|max:255',
            'order_weight' => 'nullable|integer',
            'image' => 'nullable|image|max:10240',
        ]);

        $data = $request->except('image');
        $data['order_weight'] = $data['order_weight'] ?? 0;
        $imagePath = $this->handleImageUpload($request, 'image', 'activities');
        if ($imagePath) {
            $data['image'] = $imagePath;
        }

        Activity::create($data);
        return redirect()->route('admin', ['tab' => 'tab-activities'])->with('admin_success', 'Activity added successfully.');
    }

    public function updateActivity(Request $request, $id)
    {
        $this->checkAuth();
        $request->validate([
            'pillar' => 'required|in:conservation,birdwatching,culture,safari',
            'title_id' => 'required|string|max:255',
            'title_en' => 'required|string|max:255',
            'subtitle_id' => 'nullable|string|max:150',
            'subtitle_en' => 'nullable|string|max:150',
            'description_id' => 'required|string',
            'description_en' => 'required|string',
            'duration' => 'required|string|max:60',
            'best_time' => 'nullable|string|max:60',
            'price' => 'required|numeric|min:0',
            'impact_note_id' => 'nullable|string|max:255',
            'impact_note_en' => 'nullable|string|max:255',
            'order_weight' => 'nullable|integer',
            'image' => 'nullable|image|max:10240',
        ]);

        $act = Activity::findOrFail($id);
        $data = $request->except('image');
        $imagePath = $this->handleImageUpload($request, 'image', 'activities');
        if ($imagePath) {
            if ($act->image && !str_starts_with($act->image, 'http') && file_exists(storage_path('app/public/' . $act->image))) {
                @unlink(storage_path('app/public/' . $act->image));
            }
            $data['image'] = $imagePath;
        }

        $act->update($data);
        return redirect()->route('admin', ['tab' => 'tab-activities'])->with('admin_success', 'Activity updated successfully.');
    }

    public function deleteActivity($id)
    {
        $this->checkAuth();
        $act = Activity::findOrFail($id);
        if ($act->image && !str_starts_with($act->image, 'http') && file_exists(storage_path('app/public/' . $act->image))) {
            @unlink(storage_path('app/public/' . $act->image));
        }
        $act->delete();
        return redirect()->route('admin', ['tab' => 'tab-activities'])->with('admin_success', 'Activity deleted.');
    }
}
