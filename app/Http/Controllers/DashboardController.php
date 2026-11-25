<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user()->load('role');

        return $user->isAdmin() || $user->handlesTickets()
            ? redirect()->route('tickets.processing')
            : redirect()->route('tickets.index');
    }
}