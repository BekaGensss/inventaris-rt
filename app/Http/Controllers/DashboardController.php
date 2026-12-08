<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use App\Models\Location;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = Cache::remember('dashboard_stats_v2', 30, function () {
            $categories = Category::withCount('items')->orderByDesc('items_count')->get();

            return [
                'totalItems' => Item::count(),
                'totalUnits' => (int) Item::sum('quantity'),
                'goodCount' => Item::where('condition', 'baik')->count(),
                'serviceCount' => Item::where('condition', 'perlu_servis')->count(),
                'brokenCount' => Item::where('condition', 'rusak_berat')->count(),
                'catLabels' => $categories->pluck('name')->values()->all(),
                'catCounts' => $categories->pluck('items_count')->values()->all(),
                'totalLocations' => Location::count(),
            ];
        });

        $latestItems = Item::with(['category', 'location'])
            ->latest('recorded_at')
            ->latest('id')
            ->take(6)
            ->get();

        $attentionItems = Item::with(['category', 'location'])
            ->whereIn('condition', ['perlu_servis', 'rusak_berat'])
            ->latest('updated_at')
            ->take(5)
            ->get();

        return view('dashboard', array_merge($stats, compact('latestItems', 'attentionItems')));
    }
}
