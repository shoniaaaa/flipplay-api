<?php

namespace App\Http\Controllers;

use App\Models\Media;

class MediaPageController extends Controller
{
    public function index()
    {
        $media = Media::latest()->get();

        return view('media.index', compact('media'));
    }
}
