<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class ManagerDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $complex = $user->complex;

        if (!$complex) {
            return view('manager.no_complex');
        }

        $fieldsCount = $complex->fields()->count();

        // Réservations liées aux terrains de son complexe
        $fieldIds = $complex->fields()->pluck('id');

        $todayBookings = Booking::whereIn('field_id', $fieldIds)
            ->where('booking_date', Carbon::today()->toDateString())
            ->with(['user', 'field', 'timeSlot'])
            ->get();

        $monthlyRevenue = Booking::whereIn('field_id', $fieldIds)
            ->whereMonth('booking_date', Carbon::now()->month)
            ->where('payment_status', 'paid')
            ->sum('total_amount');

        return view('manager.dashboard', compact('complex', 'fieldsCount', 'todayBookings', 'monthlyRevenue'));
    }
}