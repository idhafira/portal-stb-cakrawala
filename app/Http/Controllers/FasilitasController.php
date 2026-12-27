<?php

namespace App\Http\Controllers;

use App\Models\Fasilitas;
use Illuminate\Contracts\View\View;

class FasilitasController extends Controller
{
    public function index(): View
    {
        $fasilitas = Fasilitas::orderBy('nama')->get();

        return view('public.fasilitas.index', compact('fasilitas'));
    }
}
