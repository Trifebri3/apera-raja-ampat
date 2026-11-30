<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class DashboardController extends Controller
{
    /**
     * Display the Carbon & Impact Dashboard.
     */
    public function index(Request $request)
    {
        $lang = session('locale', 'id');

        // Check if traveler is logged in via session
        if (!session()->has('traveler')) {
            return view('user.login');
        }

        $traveler = session('traveler');
        $email = $traveler['email'];

        // Get traveler's bookings
        $bookings = Booking::where('guest_email', $email)->get();
        $bookingCount = $bookings->count();

        // Calculate travel footprint calculations
        $flightCo2 = 0;
        $boatCo2 = 0;
        $flightHours = $request->input('flight_hours', 0);
        $boatHours = $request->input('boat_hours', 0);

        if ($flightHours > 0 || $boatHours > 0) {
            $flightCo2 = $flightHours * 90;
            $boatCo2 = $boatHours * 30;
        }

        $travelFootprint = $flightCo2 + $boatCo2;

        // Calculate offset metrics
        $carbonOffsetFromBookings = $bookings->sum('carbon_offset_amount');
        
        // Filter approved bookings for gamification
        $approvedBookings = $bookings->where('certificate_status', 'approved');
        $approvedBookingCount = $approvedBookings->count();
        $approvedCarbonOffset = $approvedBookings->sum('carbon_offset_amount');

        // Challenges states (gamified based on approved bookings)
        $hasCoralChallenge = false;
        $hasMangroveChallenge = false;
        $hasDivingChallenge = false;

        foreach ($approvedBookings as $b) {
            $titleLower = strtolower($b->experience->title ?? '');
            if (str_contains($titleLower, 'coral') || str_contains($titleLower, 'karang')) {
                $hasCoralChallenge = true;
            }
            if (str_contains($titleLower, 'mangrove') || str_contains($titleLower, 'bakau')) {
                $hasMangroveChallenge = true;
            }
            if (str_contains($titleLower, 'dive') || str_contains($titleLower, 'selam') || str_contains($titleLower, 'diving')) {
                $hasDivingChallenge = true;
            }
        }

        // Calculate total points based on approved activities
        $offsetPoints = ($approvedBookingCount * 50) + (int)($approvedCarbonOffset * 2);

        // Compute gamification badge
        $badge = 'Eco Beginner';
        $badgeClass = 'from-slate-700 to-slate-900 border-slate-300';
        $badgeDesc = $lang == 'en' 
            ? 'You have started your journey to protect the marine ecosystem of Raja Ampat.' 
            : 'Anda memulai perjalanan menjaga kelestarian laut Raja Ampat.';

        if ($offsetPoints > 500) {
            $badge = 'Ambassador Raja Ampat';
            $badgeClass = 'from-cyan-900 to-slate-900 border-cyan-700';
            $badgeDesc = $lang == 'en'
                ? 'You are a prime protector, inspiring global conservation efforts!'
                : 'Anda adalah pelindung utama, menginspirasi gerakan konservasi global!';
        } elseif ($offsetPoints > 250) {
            $badge = 'Ocean Protector';
            $badgeClass = 'from-cyan-800 to-slate-800 border-cyan-600';
            $badgeDesc = $lang == 'en'
                ? 'You contribute actively to the survival of coral reefs and mangroves.'
                : 'Anda berkontribusi aktif menjaga kelangsungan terumbu karang dan mangrove.';
        } elseif ($offsetPoints > 100) {
            $badge = 'Reef Guardian';
            $badgeClass = 'from-teal-800 to-slate-800 border-teal-600';
            $badgeDesc = $lang == 'en'
                ? 'You guard the growth of new coral reefs in Dayan waters.'
                : 'Anda mengawal pertumbuhan terumbu karang baru di perairan Dayan.';
        } elseif ($offsetPoints > 20) {
            $badge = 'Ocean Explorer';
            $badgeClass = 'from-sky-850 to-slate-900 border-sky-600';
            $badgeDesc = $lang == 'en'
                ? 'You explore the beauty of the sea while remaining mindful of environmental impacts.'
                : 'Anda menjelajahi keindahan laut seraya menyadari pentingnya dampak lingkungan.';
        }

        // Certificate unlock state (unlocked if there is at least one approved booking)
        $canClaimCertificate = $approvedBookings->isNotEmpty();

        return view('user.dashboard', compact(
            'traveler', 'bookings', 'bookingCount', 'flightHours', 'boatHours', 
            'flightCo2', 'boatCo2', 'travelFootprint', 'carbonOffsetFromBookings',
            'offsetPoints', 'badge', 'badgeClass', 'badgeDesc',
            'hasCoralChallenge', 'hasMangroveChallenge', 'hasDivingChallenge',
            'canClaimCertificate', 'approvedBookings'
        ));
    }

    /**
     * Traveler Login Handler (Supports Email + Password or Email + Booking Code)
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password_or_code' => 'required|string',
        ]);

        $email = $request->email;
        $input = trim($request->password_or_code);

        // 1. Try to log in by Booking Code (e.g. #DB-00001)
        if (str_starts_with(strtoupper($input), '#DB-')) {
            $bookingIdStr = substr($input, 4);
            $bookingId = (int) $bookingIdStr;

            $booking = Booking::where('guest_email', $email)->where('id', $bookingId)->first();

            if ($booking) {
                session(['traveler' => [
                    'name' => $booking->guest_name,
                    'email' => $booking->guest_email,
                    'login_type' => 'booking_code',
                    'booking_code' => $input
                ]]);

                return redirect()->route('dashboard')->with('auth_success', 'Login successful via booking code!');
            }
        }

        // 2. Try to log in by Registered User Password
        $user = User::where('email', $email)->first();
        if ($user && Hash::check($input, $user->password)) {
            session(['traveler' => [
                'name' => $user->name,
                'email' => $user->email,
                'login_type' => 'password'
            ]]);

            return redirect()->route('dashboard')->with('auth_success', 'Login successful!');
        }

        return redirect()->back()
            ->withInput($request->only('email'))
            ->withErrors(['auth_error' => session('locale', 'id') == 'en' 
                ? 'Invalid email, password, or booking code.' 
                : 'Email, password, atau Kode Booking tidak cocok.']);
    }

    /**
     * Traveler Registration Handler
     */
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
        ]);

        session(['traveler' => [
            'name' => $user->name,
            'email' => $user->email,
            'login_type' => 'password'
        ]]);

        return redirect()->route('dashboard')->with('auth_success', 'Account registered successfully!');
    }

    /**
     * Traveler Logout
     */
    public function logout()
    {
        session()->forget('traveler');
        return redirect()->route('dashboard')->with('auth_success', 'Logged out successfully.');
    }

    /**
     * Generate printable PDF/Web digital certificate.
     */
    public function generateCertificate(Request $request)
    {
        if (!session()->has('traveler')) {
            return redirect()->route('dashboard')->withErrors(['cert_error' => 'Please login to claim certificates.']);
        }

        $traveler = session('traveler');
        $bookingId = $request->input('booking_id');

        // Verify that this specific booking exists for the traveler and is approved
        $booking = Booking::where('guest_email', $traveler['email'])
            ->where('id', $bookingId)
            ->where('certificate_status', 'approved')
            ->first();

        if (!$booking) {
            return redirect()->route('dashboard')->withErrors(['cert_error' => 'Selected booking is not approved for a certificate yet.']);
        }

        $name = $traveler['name'];
        $contribution = $booking->experience->title;
        $offset = $booking->carbon_offset_amount;
        $date = date('d F Y', strtotime($booking->updated_at));
        $certCode = $booking->certificate_code;

        return view('user.certificate', compact('name', 'contribution', 'offset', 'date', 'certCode'));
    }
}
