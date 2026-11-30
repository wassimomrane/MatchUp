<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Complex;
use App\Models\Booking;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_users' => User::count(),
            'total_complexes' => Complex::count(),
            'pending_complexes' => Complex::where('is_approved', false)->count(),
            'total_bookings' => Booking::count(),
        ];

        return view('admin.dashboard', compact('stats'));
    }
}