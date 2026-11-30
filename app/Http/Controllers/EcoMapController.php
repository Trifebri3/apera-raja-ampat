<?php

namespace App\Http\Controllers;

use App\Models\Spot;
use Illuminate\Http\Request;

class EcoMapController extends Controller
{
    /**
     * Show the interactive Eco Map page.
     */
    public function index()
    {
        $spots = Spot::all();
        return view('public.map', compact('spots'));
    }

    /**
     * API to fetch all spots as JSON.
     */
    public function getSpots()
    {
        return response()->json(Spot::all());
    }

    /**
     * API to compute routing metrics between two points.
     */
    public function calculateRoute(Request $request)
    {
        $request->validate([
            'from_id' => 'required|exists:spots,id',
            'to_id' => 'required|exists:spots,id',
            'boat_type' => 'required|in:traditional,speedboats',
        ]);

        $from = Spot::find($request->from_id);
        $to = Spot::find($request->to_id);

        $distance = $this->haversineDistance(
            $from->latitude, $from->longitude,
            $to->latitude, $to->longitude
        ); // in km

        // Metrics calculations
        // Traditional boat: 15 km/h, fuel: 0.2 Liters/km, CO2: 2.68 kg per Liter
        // Speedboat: 40 km/h, fuel: 0.6 Liters/km, CO2: 2.68 kg per Liter
        $speed = $request->boat_type === 'speedboats' ? 40 : 15;
        $fuelPerKm = $request->boat_type === 'speedboats' ? 0.6 : 0.2;

        $durationMinutes = round(($distance / $speed) * 60);
        $fuelUsed = round($distance * $fuelPerKm, 2);
        $carbonOutput = round($fuelUsed * 2.68, 2); // 2.68kg CO2 per Liter of diesel/petrol

        // Determine accessibility
        $accessibility = 'Easy';
        if ($distance > 5) {
            $accessibility = 'Moderate';
        }
        if ($distance > 15 || $to->category === 'dive_spot' && str_contains(strtolower($to->name), 'wall')) {
            $accessibility = 'Advanced (Arus Kuat)';
        }

        return response()->json([
            'from_name' => $from->name,
            'to_name' => $to->name,
            'distance_km' => round($distance, 2),
            'duration_minutes' => $durationMinutes,
            'fuel_liters' => $fuelUsed,
            'carbon_kg' => $carbonOutput,
            'accessibility' => $accessibility,
            'path' => [
                ['lat' => (float)$from->latitude, 'lng' => (float)$from->longitude],
                ['lat' => (float)$to->latitude, 'lng' => (float)$to->longitude]
            ]
        ]);
    }

    /**
     * Calculate distance using Haversine formula.
     */
    private function haversineDistance($lat1, $lon1, $lat2, $lon2)
    {
        $earthRadius = 6371; // kilometers

        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);

        $a = sin($dLat / 2) * sin($dLat / 2) +
             cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
             sin($dLon / 2) * sin($dLon / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadius * $c;
    }
}
