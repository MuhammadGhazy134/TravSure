<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        if (!Auth::guard('buyer')->check()) {
            return redirect()->route('buyer.login');
        }

        $buyer = Auth::guard('buyer')->user();

        return view('buyer.home', compact('buyer'));
    }
}