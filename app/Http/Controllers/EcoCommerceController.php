<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class EcoCommerceController extends Controller
{
    /**
     * Display the local marketplace page.
     */
    public function index()
    {
        $products = Product::all();
        $merchants = Product::distinct()->pluck('merchant_name');
        
        $settings = [
            'commerce_title_id' => \App\Models\Setting::get('commerce_title_id', 'Eco-Commerce UMKM Dayan'),
            'commerce_title_en' => \App\Models\Setting::get('commerce_title_en', 'Eco-Commerce UMKM Dayan'),
            'commerce_desc_id' => \App\Models\Setting::get('commerce_desc_id', 'Dukung perekonomian warga lokal. 100% pendapatan hasil penjualan disalurkan langsung kepada perajin dan kelompok tani Pulau Dayan.'),
            'commerce_desc_en' => \App\Models\Setting::get('commerce_desc_en', 'Dukungan penuh perekonomian warga lokal. 100% of proceeds are transferred directly to the artisans and coconut farmers of Dayan village.'),
            'commerce_image' => \App\Models\Setting::get('commerce_image', ''),
        ];
        return view('public.commerce', compact('products', 'merchants', 'settings'));
    }
}
