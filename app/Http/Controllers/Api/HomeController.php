<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\HomeService;
use App\Http\Resources\Home;

class HomeController extends Controller
{
    public function __construct(HomeService $homeService)
    {
        $this->homeService = $homeService;
    }

    public function index()
    {
        try {
            \App\Models\VisitLog::firstOrCreate([
                'ip_address' => request()->ip(),
                'visit_date' => now()->toDateString()
            ]);
        } catch (\Exception $e) {
            // Silence unique index duplicate constraint conflicts
        }

        $res = $this->homeService->index();
        return resSuccess($res);
    }

    public function clickBanner($id)
    {
        $banner = \App\Models\Banner::findOrFail($id);
        $banner->increment('clicks');
        
        \App\Models\ClickLog::create([
            'log_type' => 'banner_click',
            'item_id' => $banner->id,
            'item_name' => $banner->name ?? 'Leaderboard Ads',
            'ip_address' => request()->ip()
        ]);
        
        return resSuccess(null, 200, 'Click logged successfully.');
    }
}
