<?php

namespace App\Http\Controllers;

use App\Models\Experience;
use App\Models\Booking;
use App\Models\User;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    /**
     * Display packages and bookings form.
     */
    public function index()
    {
        $experiences = Experience::all();
        return view('public.experiences', compact('experiences'));
    }

    /**
     * Store a new booking and generate a WhatsApp checkout link.
     */
    public function store(Request $request)
    {
        $request->validate([
            'experience_id' => 'required|exists:experiences,id',
            'guest_name' => 'required|string|max:255',
            'guest_email' => 'required|email|max:255',
            'guest_phone' => 'required|string|max:20',
            'booking_date' => 'required|date|after_or_equal:today',
            'participants' => 'required|integer|min:1|max:10',
        ]);

        $experience = Experience::find($request->experience_id);
        $totalPrice = $experience->price * $request->participants;
        $carbonOffset = $experience->carbon_offset_estimate * $request->participants;

        $booking = Booking::create([
            'experience_id' => $request->experience_id,
            'guest_name' => $request->guest_name,
            'guest_email' => $request->guest_email,
            'guest_phone' => $request->guest_phone,
            'booking_date' => $request->booking_date,
            'participants' => $request->participants,
            'total_price' => $totalPrice,
            'carbon_offset_amount' => $carbonOffset,
            'status' => 'pending',
        ]);

        $bookingCode = '#DB-' . str_pad($booking->id, 5, '0', STR_PAD_LEFT);

        // Automatically create a user account if one doesn't exist for this email
        $userExists = User::where('email', $request->guest_email)->exists();
        $accountCreated = false;
        if (!$userExists) {
            User::create([
                'name' => $request->guest_name,
                'email' => $request->guest_email,
                'password' => bcrypt($bookingCode),
                'role' => 'user',
            ]);
            $accountCreated = true;
        }

        // Generate WhatsApp message
        $formattedPrice = 'Rp ' . number_format($totalPrice, 0, ',', '.');
        $phoneNum = '6281240124494'; // Official Dayan Dive Homestay WhatsApp
        $message = "*BOOKING DAYAN DIVE HOMESTAY*\n"
                 . "----------------------------------------\n"
                 . "Booking Code: " . $bookingCode . "\n"
                 . "Guest Name: " . $booking->guest_name . "\n"
                 . "Package: " . $experience->title . " (" . $experience->category . ")\n"
                 . "Date: " . date('d M Y', strtotime($booking->booking_date)) . "\n"
                 . "Guests: " . $booking->participants . " person(s)\n"
                 . "Total: " . $formattedPrice . "\n"
                 . "Conservation Impact: *" . $carbonOffset . " kg CO2e*\n"
                 . "----------------------------------------\n"
                 . "Hello Dayan Dive Homestay, I would like to inquire about accommodation and booking availability.";

        $whatsappUrl = 'https://wa.me/' . $phoneNum . '?text=' . urlencode($message);

        return redirect()->back()->with([
            'booking_success' => true,
            'whatsapp_url' => $whatsappUrl,
            'booking_code' => $bookingCode,
            'total_price' => $formattedPrice,
            'carbon_offset' => $carbonOffset,
            'account_created' => $accountCreated,
        ]);
    }
}

