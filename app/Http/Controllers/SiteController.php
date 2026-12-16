<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Service;
use App\Models\TeamMember;
use Illuminate\View\View;

class SiteController extends Controller
{
    public function home(): View
    {
        return view('home', [
            'services' => Service::query()->orderBy('sort_order')->orderBy('id')->get(),
            'gallery' => Product::query()
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->orderBy('name')
                ->get(),
        ]);
    }

    public function about(): View
    {
        return view('about', [
            'management' => TeamMember::query()->orderBy('sort_order')->orderBy('id')->take(4)->get(),
        ]);
    }

    public function management(): View
    {
        return view('about.management', [
            'team' => TeamMember::query()->orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    public function services(): View
    {
        return view('services', [
            'services' => Service::query()->orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    public function innovation(): View
    {
        return view('innovation');
    }
}
