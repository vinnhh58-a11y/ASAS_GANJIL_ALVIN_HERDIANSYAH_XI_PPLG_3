<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function home()
    {
        $fasilitas = Fasilitas::latest()->get();
        return view('public.home', compact('fasilitas'));
    }
    public function guru()
    {
        $guru = Guru::with('mapel')->orderBy('nama_guru')->get();
        return view('public.guru', compact('guru'));
    }
    public function profil()
    {
        $profil = Profil::first();
        return view('public.profil', compact('profil'));
    }

}
