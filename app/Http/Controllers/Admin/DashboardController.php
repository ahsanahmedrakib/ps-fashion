<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\Product;
use App\Models\Service;
use App\Models\TeamMember;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'counts' => [
                'products' => Product::count(),
                'services' => Service::count(),
                'team' => TeamMember::count(),
                'messages' => ContactMessage::count(),
                'admins' => User::count(),
            ],
            'recentProducts' => Product::query()->latest()->take(5)->get(),
        ]);
    }
}
