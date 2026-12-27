<?php

namespace App\Http\Controllers;

use App\Models\ProgramStudi;
use Illuminate\Contracts\View\View;

class ProdiController extends Controller
{
    public function index(): View
    {
        $programStudis = ProgramStudi::orderBy('nama')->get();

        return view('public.prodi.index', compact('programStudis'));
    }
}
