<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $applications = $user->applications()->with('course')->latest()->get();
        $reviews = $user->reviews()->with('course')->latest()->get();

        return view('dashboard.index', compact('applications', 'reviews'));
    }
}