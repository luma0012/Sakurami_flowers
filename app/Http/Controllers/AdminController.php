<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Flower;

class AdminController extends Controller
{
    public function index()
    {
        $totalUsers = User::count();

        $totalFlowers = Flower::count();

        $recentUsers = User::latest()
            ->take(5)
            ->get();

        $recentFlowers = Flower::with('user')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.index', compact(
            'totalUsers',
            'totalFlowers',
            'recentUsers',
            'recentFlowers'
        ));
    }
}
