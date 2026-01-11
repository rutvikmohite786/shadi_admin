<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function index(): View
    {
        // Get statistics from the shadi database
        $stats = [
            'total_users' => DB::table('users')->count(),
            'active_users' => DB::table('users')->where('is_active', true)->count(),
            'male_users' => DB::table('users')->where('gender', 'male')->count(),
            'female_users' => DB::table('users')->where('gender', 'female')->count(),
            'today_registrations' => DB::table('users')
                ->whereDate('created_at', today())
                ->count(),
            'verified_users' => DB::table('users')->where('is_verified', true)->count(),
        ];

        return view('admin.dashboard', compact('stats'));
    }
}

