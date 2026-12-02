<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use App\Models\Offer;
use App\Models\Review;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'totalPublishedOffers' => Offer::query()->visible()->count(),
            'totalExpiringOffers' => Offer::query()->expiringSoon()->count(),
            'totalReviews' => Review::query()->count(),
            'totalPosts' => BlogPost::query()->count(),
        ]);
    }
}