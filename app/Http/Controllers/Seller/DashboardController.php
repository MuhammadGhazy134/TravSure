<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        if (!Auth::guard('seller')->check()) {
            return redirect()->route('seller.login');
        }

        $seller = Auth::guard('seller')->user();

        return view('seller.dashboard.index', compact('seller'));
    }
}