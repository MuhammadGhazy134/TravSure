<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use App\Models\PusatBantuan;
use Illuminate\Http\Request;

class FaqController extends Controller
{
    public function index(Request $request)
    {
        $query = Faq::query();

        if ($request->filled('cari')) {
            $query->where(function ($q) use ($request) {
                $q->where('judul', 'like', '%' . $request->cari . '%')
                  ->orWhere('deskripsi', 'like', '%' . $request->cari . '%');
            });
        }

        $faqs = $query->orderBy('kategori')->get();

        $pusatBantuan = PusatBantuan::first();

        return view('buyer.faq.index', compact('faqs', 'pusatBantuan'));
    }

    public function help()
    {
        $pusatBantuan = PusatBantuan::all();

        return view('buyer.help.index', compact('pusatBantuan'));
    }
}
