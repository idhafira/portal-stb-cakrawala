<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class ProfilController extends Controller
{
    public function index(): View
    {
        return view('public.profil');
    }
}
