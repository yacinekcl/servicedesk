<?php

namespace App\Http\Controllers;

use App\Services\DashboardStats;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    public function index(Request $request, DashboardStats $stats)
    {
        $period = (string) $request->query('period', 'month');

        if (! isset(DashboardStats::PERIODS[$period])) {
            $period = 'month';
        }

        return view('admin.dashboard', [
            'periods' => DashboardStats::PERIODS,
            ...$stats->build($period),
        ]);
    }
}