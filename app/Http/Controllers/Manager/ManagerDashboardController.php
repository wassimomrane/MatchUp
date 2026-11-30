<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Field;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ManagerDashboardController extends Controller
{
    public function index(Request $request): View
    {
        $complexes = $request->user()->complexes()->withCount('fields')->orderBy('name')->get();

        // Terrains de tous les complexes du gérant
        $fieldIds = Field::whereIn('complex_id', $complexes->pluck('id'))->pluck('id');
        $fieldsCount = $fieldIds->count();

        $todayBookings = Booking::whereIn('field_id', $fieldIds)
            ->whereDate('booking_date', Carbon::today())
            ->where('status', '!=', 'cancelled')
            ->with(['user', 'field', 'timeSlot'])
            ->get()
            ->sortBy(fn (Booking $booking) => $booking->timeSlot->start_time);

        $monthlyRevenue = Booking::whereIn('field_id', $fieldIds)
            ->whereBetween('booking_date', [Carbon::now()->startOfMonth(), Carbon::now()->endOfMonth()])
            ->where('payment_status', 'paid')
            ->sum('total_amount');

        return view('manager.dashboard', compact('complexes', 'fieldsCount', 'todayBookings', 'monthlyRevenue'));
    }
}
