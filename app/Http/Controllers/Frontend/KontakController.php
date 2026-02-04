<?php

// app/Http/Controllers/Frontend/KontakController.php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class KontakController extends Controller
{
    /**
     * Menampilkan halaman kontak.
     */
    public function index()
    {
        // View ini akan mengacu pada resources/views/frontend/kontak.blade.php
        return view('frontend.kontak'); 
    }
}