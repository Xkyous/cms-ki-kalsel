<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Commissioner;
use Illuminate\Support\Str;

class CommissionerController extends Controller
{
    /**
     * Halaman daftar komisioner
     */
    public function index()
    {
        $commissioners = Commissioner::orderBy('order')->get();

        foreach ($commissioners as $commissioner) {
            if (!$commissioner->slug) {
                $commissioner->update([
                    'slug' => Str::slug($commissioner->name) . '-' . $commissioner->id
                ]);
            }
        }

        return view('frontend.commissioner_list', [
            'commissioners' => $commissioners,
            'page_title' => 'Profil Komisioner'
        ]);
    }


    /**
     * Halaman detail komisioner
     */
    public function show($slug)
    {
        $commissioner = Commissioner::where('slug', $slug)->firstOrFail();

        $page_title = $commissioner->name;

        return view('frontend.commissioner_detail', compact(
            'commissioner',
            'page_title'
        ));
    }
}
