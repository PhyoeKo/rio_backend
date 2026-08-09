<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

use App\Models\League;
use App\Models\Team;
use App\Models\Channel;
use App\Models\Blog;
use App\Models\Game;

class DashboardController extends Controller
{
    public function index(){
        $totalLeagues = League::count();
        $totalTeams = Team::count();
        $totalChannels = Channel::count();
        $totalNews = Blog::count();
        $totalGames = Game::count();

        $totalBannerClicks = \App\Models\Banner::sum('clicks');
        $totalAdClicks = \App\Models\Ads::sum('clicks');

        // Fetch last 10 days of visits
        $last10DaysVisits = \App\Models\VisitLog::select('visit_date', \Illuminate\Support\Facades\DB::raw('count(*) as count'))
            ->where('visit_date', '>=', now()->subDays(9)->toDateString())
            ->groupBy('visit_date')
            ->orderBy('visit_date', 'asc')
            ->get();

        $dates = [];
        $visitCounts = [];
        for ($i = 9; $i >= 0; $i--) {
            $date = now()->subDays($i)->toDateString();
            $label = now()->subDays($i)->format('M d');
            $dates[] = $label;
            
            $log = $last10DaysVisits->firstWhere('visit_date', $date);
            $visitCounts[] = $log ? $log->count : 0;
        }

        return view('admin.dashboard', compact(
            'totalLeagues', 'totalTeams', 'totalChannels', 'totalNews', 'totalGames',
            'totalBannerClicks', 'totalAdClicks', 'dates', 'visitCounts'
        ));
    }
}
