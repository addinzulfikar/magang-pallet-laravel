<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class HaloController extends Controller
{
    public function index(): View
    {
        return view('halo', [
            'nama' => 'Addin',
            'jam' => now()->format('H:i'),
        ]);
    }
}
