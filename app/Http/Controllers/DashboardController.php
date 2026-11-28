<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user()->load('role');

        return match (true) {
            $user->isAdmin() => redirect()->route('admin.dashboard'),
            $user->handlesTickets() => redirect()->route('tickets.processing'),
            default => redirect()->route('tickets.index'),
        };
    }
}