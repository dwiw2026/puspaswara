<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Models\Feature;
use App\Models\News;
use App\Models\Teacher;
use App\Models\Gallery;
use Illuminate\Http\Request;

class LandingController extends Controller
{
    public function index()
    {
        $settings = Setting::pluck('value', 'key')->toArray();
        $features = Feature::all();
        $news = News::where('status', 'published')->latest()->take(3)->get();
        $teachers = Teacher::all();
        $galleries = Gallery::latest()->take(6)->get();

        return view('welcome', compact('settings', 'features', 'news', 'teachers', 'galleries'));
    }
}
