<?php

namespace App\Http\Controllers;

use App\Models\ConservationArea;
use Illuminate\Http\Request;

class ConservationController extends Controller
{
    /**
     * Display the conservation areas and zones dashboard.
     */
    public function index()
    {
        $areas = ConservationArea::all();
        
        // Calculate summary statistics
        $goodCount = ConservationArea::where('health_status', 'good')->count();
        $warningCount = ConservationArea::where('health_status', 'warning')->count();
        $criticalCount = ConservationArea::where('health_status', 'critical')->count();
        $totalAreas = ConservationArea::count() ?: 1;

        $healthIndex = round((($goodCount * 100) + ($warningCount * 50) + ($criticalCount * 10)) / $totalAreas, 1);
        $totalCarbon = ConservationArea::sum('carbon_stock');
        $averageBiodiversity = round(ConservationArea::avg('biodiversity_index') ?: 0, 2);

        $settings = [
            'conservation_title_id' => \App\Models\Setting::get('conservation_title_id', 'Kawasan Konservasi Laut Dayan'),
            'conservation_title_en' => \App\Models\Setting::get('conservation_title_en', 'Dayan Marine Conservation Zones'),
            'conservation_desc_id' => \App\Models\Setting::get('conservation_desc_id', 'Monitoring kesehatan perairan laut Pulau Dayan menggunakan pemetaan koordinat titik GIS dan zona konservasi terumbu karang.'),
            'conservation_desc_en' => \App\Models\Setting::get('conservation_desc_en', 'Monitoring the health and biological indicators of Dayan Island marine areas using GIS coordinates and custom conservation zones.'),
            'conservation_image' => \App\Models\Setting::get('conservation_image', ''),
        ];

        return view('public.conservation', compact('areas', 'goodCount', 'warningCount', 'criticalCount', 'healthIndex', 'totalCarbon', 'averageBiodiversity', 'settings'));
    }

    /**
     * API to fetch conservation area data.
     */
    public function getAreas()
    {
        return response()->json(ConservationArea::all());
    }
}
