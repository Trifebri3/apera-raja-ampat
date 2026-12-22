<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Experience;
use App\Models\ConservationArea;
use App\Models\Product;
use Illuminate\Http\Request;

class PageController extends Controller
{
    /**
     * Show the Home page with dynamic highlights and stats.
     */
    public function home()
    {
        $experiences = Experience::all();
        $conservationAreas = ConservationArea::all();
        $spots = \App\Models\Spot::all();
        $articles = Article::latest()->limit(3)->get();
        $galleryItems = \App\Models\GalleryItem::limit(8)->get();
        
        // Calculate dynamic stats
        $totalMangroves = 2500 + (\App\Models\Booking::whereHas('experience', function($q) {
            $q->where('category', 'Mangrove Tour');
        })->sum('participants') * 5); // 5 mangroves per tour

        $totalCarbonOffset = ConservationArea::sum('carbon_stock') + \App\Models\Booking::sum('carbon_offset_amount');
        $umkmCount = Product::distinct('merchant_name')->count() ?: 3;
        $reefArea = ConservationArea::count() * 0.5; // each area represents 0.5 hectares

        // Retrieve settings
        $settings = [
            'hero_title_id' => \App\Models\Setting::get('hero_title_id', 'Rasakan Keindahan Alami Raja Ampat, Dekat dengan Alam'),
            'hero_title_en' => \App\Models\Setting::get('hero_title_en', 'Discover Raja Ampat, Stay Close to Nature'),
            'hero_desc_id' => \App\Models\Setting::get('hero_desc_id', 'Rasakan keramahan pulau yang autentik, jelajahi lanskap bawah laut Selat Dampier yang luar biasa, dan jadilah bagian dari komunitas yang menjaga keindahan Raja Ampat.'),
            'hero_desc_en' => \App\Models\Setting::get('hero_desc_en', 'Experience island hospitality, explore extraordinary marine landscapes, and become part of a community protecting the beauty of Raja Ampat.'),
            'hero_youtube_id' => \App\Models\Setting::get('hero_youtube_id', 'A6rSeLzvClg'),
            'story_title_id' => \App\Models\Setting::get('story_title_id', 'Inti dari Apa yang Kami Lakukan'),
            'story_title_en' => \App\Models\Setting::get('story_title_en', 'At The Heart Of What We Do'),
            'story_desc_id' => \App\Models\Setting::get('story_desc_id', 'Dengan menginap di Dayan Dive Homestay, Anda menjadi bagian dari upaya pelestarian lingkungan yang indah namun rapuh ini. Berafiliasi dengan Apera Foundation, misi kami menghubungkan keramahan ekowisata autentik, pemberdayaan masyarakat adat Papua, dan restorasi terumbu karang nyata untuk menjaga surga ini tetap lestari bagi generasi mendatang.'),
            'story_desc_en' => \App\Models\Setting::get('story_desc_en', 'By staying at Dayan Dive Homestay, you become part of the effort to protect this beautiful yet fragile environment. Affiliated with Apera Foundation, our mission connects authentic island hospitality, indigenous community empowerment, and direct coral reef restoration to leave this sanctuary better than we found it.'),
            'story_image' => \App\Models\Setting::get('story_image', 'https://images.unsplash.com/photo-1544551763-46a013bb70d5?auto=format&fit=crop&w=1200&q=80'),
        ];

        return view('public.home', compact('experiences', 'conservationAreas', 'spots', 'articles', 'galleryItems', 'totalMangroves', 'totalCarbonOffset', 'umkmCount', 'reefArea', 'settings'));
    }

    /**
     * Show the About page with history timeline.
     */
    public function about()
    {
        $team = \App\Models\TeamMember::orderBy('order_weight')->get();
        $settings = [
            'about_title_id' => \App\Models\Setting::get('about_title_id', 'Kisah Pulau Dayan'),
            'about_title_en' => \App\Models\Setting::get('about_title_en', 'The Story of Dayan Island'),
            'about_desc_id' => \App\Models\Setting::get('about_desc_id', 'Perjalanan transformasi komunitas nelayan lokal menjaga kelestarian hayati dan membangun ekowisata mandiri di jantung Raja Ampat.'),
            'about_desc_en' => \App\Models\Setting::get('about_desc_en', 'The transformation of a local fishing village into a marine sanctuary and community-run ecotourism hub.'),
            'about_image' => \App\Models\Setting::get('about_image', 'https://images.unsplash.com/photo-1506929562872-bb421503ef21?auto=format&fit=crop&w=1920&q=80') ?: 'https://images.unsplash.com/photo-1506929562872-bb421503ef21?auto=format&fit=crop&w=1920&q=80',
        ];
        return view('public.about', compact('team', 'settings'));
    }

    /**
     * Show the Education & Article hub.
     */
    public function education(Request $request)
    {
        $query = Article::query();

        if ($request->has('category') && $request->category != '') {
            $query->where('category', $request->category);
        }

        if ($request->has('search') && $request->search != '') {
            $searchTerm = '%' . $request->search . '%';
            $query->where(function($q) use ($searchTerm) {
                $q->where('title', 'like', $searchTerm)
                  ->orWhere('content', 'like', $searchTerm)
                  ->orWhere('seo_keywords', 'like', $searchTerm);
            });
        }

        $articles = $query->orderBy('created_at', 'desc')->get();
        $categories = Article::distinct()->pluck('category');

        return view('public.education', compact('articles', 'categories'));
    }

    /**
     * Show a single article detail.
     */
    public function articleDetail($slug)
    {
        $article = Article::where('slug', $slug)->firstOrFail();
        $related = Article::where('category', $article->category)
            ->where('id', '!=', $article->id)
            ->limit(3)
            ->get();

        return view('public.article_detail', compact('article', 'related'));
    }

    /**
     * Show the Photo Gallery page.
    /**
     * Show the Photo Gallery page.
     */
     public function gallery()
     {
         $galleryItems = \App\Models\GalleryItem::orderBy('id', 'desc')->get();
         $settings = [
             'gallery_title_id' => \App\Models\Setting::get('gallery_title_id', 'Galeri Foto Pulau Dayan'),
             'gallery_title_en' => \App\Models\Setting::get('gallery_title_en', 'Dayan Island Gallery'),
             'gallery_desc_id' => \App\Models\Setting::get('gallery_desc_id', 'Melihat sekilas keindahan bawah laut, aksi konservasi komunitas, dan kehidupan sehari-hari di homestay Dayan.'),
             'gallery_desc_en' => \App\Models\Setting::get('gallery_desc_en', 'A glimpse into the underwater beauty, community conservation actions, and daily life at Dayan homestay.'),
             'gallery_image' => \App\Models\Setting::get('gallery_image', 'https://images.unsplash.com/photo-1682687220063-4742bd7fd538?auto=format&fit=crop&w=1920&q=80') ?: 'https://images.unsplash.com/photo-1682687220063-4742bd7fd538?auto=format&fit=crop&w=1920&q=80',
         ];
         return view('public.gallery', compact('galleryItems', 'settings'));
     }
 
    /**
     * Show the Resorts & Island Accommodations page (100% dynamic from DB).
     */
    public function resorts()
    {
        $resorts = \App\Models\Resort::orderBy('order_weight')->orderBy('id')->get();
        $spots = \App\Models\Spot::where('category', 'homestay')->orWhere('name', 'like', '%Dayan%')->get();
        $settings = [
            'resorts_title_id' => \App\Models\Setting::get('resorts_title_id', 'PENGINAPAN & PONDOK PULAU'),
            'resorts_title_en' => \App\Models\Setting::get('resorts_title_en', 'RESORTS & ISLAND COTTAGES'),
            'resorts_desc_id' => \App\Models\Setting::get('resorts_desc_id', 'Terbangun diiringi suara ombak tenang Selat Dampier. Pondok kayu tradisional atas air dan saung pantai pasir putih yang dibangun secara berkelanjutan dengan tenaga surya dan keramahan keluarga pulau.'),
            'resorts_desc_en' => \App\Models\Setting::get('resorts_desc_en', 'Wake up to the gentle rhythm of the Dampier Strait. Handcrafted traditional wooden overwater bungalows and beachfront saungs powered by clean solar energy, surrounded by world-record marine biodiversity.'),
            'resorts_image' => \App\Models\Setting::get('resorts_image', 'https://images.unsplash.com/photo-1544551763-46a013bb70d5?auto=format&fit=crop&w=1920&q=80') ?: 'https://images.unsplash.com/photo-1544551763-46a013bb70d5?auto=format&fit=crop&w=1920&q=80',
        ];
        return view('public.resorts', compact('resorts', 'spots', 'settings'));
    }

    /**
     * Show the Diving Expeditions & Dive Sites page (100% dynamic from DB).
     */
    public function diving()
    {
        $diveSites = \App\Models\DiveSite::orderBy('order_weight')->orderBy('id')->get();
        $spots = \App\Models\Spot::where('category', 'dive_spot')->get();
        $settings = [
            'diving_title_id' => \App\Models\Setting::get('diving_title_id', 'TITIK SELAM & EKSPEDISI MENYELAM'),
            'diving_title_en' => \App\Models\Setting::get('diving_title_en', 'DIVING EXPEDITIONS & DIVE SITES'),
            'diving_desc_id' => \App\Models\Setting::get('diving_desc_id', 'Selami episentrum keanekaragaman hayati terumbu karang terkaya di dunia. Dipandu oleh divemaster asli Papua dengan SOP keselamatan internasional.'),
            'diving_desc_en' => \App\Models\Setting::get('diving_desc_en', 'Immerse yourself in the global epicenter of marine biodiversity. Guided by indigenous Papuan divemasters upheld by international safety SOPs.'),
            'diving_image' => \App\Models\Setting::get('diving_image', 'https://images.unsplash.com/photo-1544551763-46a013bb70d5?auto=format&fit=crop&w=1920&q=80') ?: 'https://images.unsplash.com/photo-1544551763-46a013bb70d5?auto=format&fit=crop&w=1920&q=80',
        ];
        return view('public.diving', compact('diveSites', 'spots', 'settings'));
    }

    /**
     * Show the Island Activities & Cultural Experiences page (100% dynamic from DB).
     */
    public function activities()
    {
        $activities = \App\Models\Activity::orderBy('order_weight')->orderBy('id')->get();
        $activitiesByPillar = $activities->groupBy('pillar');
        $experiences = \App\Models\Experience::all();
        $settings = [
            'activities_title_id' => \App\Models\Setting::get('activities_title_id', 'AKTIVITAS, KONSERVASI & BUDAYA'),
            'activities_title_en' => \App\Models\Setting::get('activities_title_en', 'ACTIVITIES, CONSERVATION & CULTURE'),
            'activities_desc_id' => \App\Models\Setting::get('activities_desc_id', 'Lebih dari sekadar liburan biasa. Rasakan hubungan mendalam dengan alam dan masyarakat kepulauan melalui aksi restorasi terumbu karang, pengamatan Cendrawasih, dan kearifan tradisi adat pesisir.'),
            'activities_desc_en' => \App\Models\Setting::get('activities_desc_en', 'Far beyond a conventional holiday. Experience a transformative connection with nature and indigenous islanders through hands-on coral restoration, bird-of-paradise treks, and customary Papuan traditions.'),
            'activities_image' => \App\Models\Setting::get('activities_image', 'https://images.unsplash.com/photo-1506929562872-bb421503ef21?auto=format&fit=crop&w=1920&q=80') ?: 'https://images.unsplash.com/photo-1506929562872-bb421503ef21?auto=format&fit=crop&w=1920&q=80',
        ];
        return view('public.activities', compact('activities', 'activitiesByPillar', 'experiences', 'settings'));
    }
}