<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Gallery;
use Illuminate\View\View;

class GalleryPublicController extends Controller
{
    /**
     * Tampilkan halaman galeri portofolio publik dengan filter real-time & lightbox JS.
     */
    public function index(): View
    {
        $categories = Category::whereHas('galleries')
            ->orderBy('name')
            ->get();

        $galleries = Gallery::with('category')
            ->latest()
            ->get();

        return view('galleries.index', compact('galleries', 'categories'));
    }
}
