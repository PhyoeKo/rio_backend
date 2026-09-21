<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\AdsService;
use App\Http\Resources\AdsCollection;

class AdsController extends Controller
{
    public function __construct(AdsService $adsService)
    {
        $this->adsService = $adsService;
    }

    public function index()
    {
        $res = $this->adsService->index();
        foreach ($res as $ad) {
            \App\Models\ClickLog::create([
                'log_type' => 'ad_view',
                'item_id' => $ad->id,
                'item_name' => $ad->title ?? 'Entry Ads',
                'ip_address' => request()->ip()
            ]);
        }
        return resSuccess(new AdsCollection($res));
    }

    public function clickAd($id)
    {
        $ad = \App\Models\Ads::findOrFail($id);
        $ad->increment('clicks');
        
        \App\Models\ClickLog::create([
            'log_type' => 'ad_click',
            'item_id' => $ad->id,
            'item_name' => $ad->title ?? 'Entry Ads',
            'ip_address' => request()->ip()
        ]);
        
        return resSuccess(null, 200, 'Click logged successfully.');
    }
}
