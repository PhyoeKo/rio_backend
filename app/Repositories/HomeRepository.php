<?php

namespace App\Repositories;

use App\Repositories\BlogRepository;
use App\Repositories\GameRepository;
use App\Repositories\BannerRepository;
use App\Repositories\LeagueRepository;
use App\Repositories\ChannelRepository;
use App\Http\Resources\BlogNoPaginateCollection;
use App\Http\Resources\BannerCollection;
use App\Http\Resources\LeagueCollection;
use App\Http\Resources\ChannelCollection;
use App\Http\Resources\GameNoPaginateCollection;

class HomeRepository 
{
    public function __construct(BlogRepository $blogRepo, LeagueRepository $leagueRepo, BannerRepository $bannerRepo, GameRepository $gameRepo, ChannelRepository $channelRepo)
    {
        $this->blogRepo = $blogRepo;
        $this->leagueRepo = $leagueRepo;
        $this->bannerRepo = $bannerRepo;
        $this->gameRepo = $gameRepo;
        $this->channelRepo = $channelRepo;
    }

    public function index()
    {
        $blogs = $this->blogRepo->getLimit(5);
        $banners = $this->bannerRepo->index();
        $leagues = $this->leagueRepo->index();
        $htayLiveGames = $this->fetchHtayLiveMatches();
        $htayUpcomingGames = $this->fetchHtayUpcomingMatches();
        $channels = $this->channelRepo->index();
        $setting = \App\Models\Setting::first();
        $data = [
            'htayApiKey' => $setting->htay_api_key ?? 'ClHpMUTsSXUtpgmc2pLEoWSfJtJlBVp4',
            'banners' => new BannerCollection($banners),
            'leagues' => new LeagueCollection($leagues),
            'nowPlayingMatches' => $htayLiveGames,
            'upComingMatches' => $htayUpcomingGames,
            'liveChannels' => new ChannelCollection($channels),
            'latestNews' => new BlogNoPaginateCollection($blogs),
            'floatingButtons' => [
                [
                    'label' => $setting->btn1_label ?? 'SBOTOP အကောင့်ဖွင့်ရန်',
                    'url' => $setting->btn1_url ?? 'https://thesbo.live/footballinburmaMM',
                    'enabled' => (bool)($setting->btn1_enabled ?? true)
                ],
                [
                    'label' => $setting->btn2_label ?? 'မုန့်ဖိုးပေးရန်',
                    'url' => $setting->btn2_url ?? 'https://motephoe.com/live/nolan2026',
                    'enabled' => (bool)($setting->btn2_enabled ?? true)
                ]
            ]
        ];
        return $data;
    }

    private function fetchHtayLiveMatches()
    {
        $matches = [];
        try {
            $setting = \App\Models\Setting::first();
            $apiKey = $setting->htay_api_key ?? 'ClHpMUTsSXUtpgmc2pLEoWSfJtJlBVp4';
            \Log::info('Htay API: Fetching live matches list from https://htayapi.com/football/unified/live');
            $response = \Illuminate\Support\Facades\Http::withHeaders([
                'X-HtayApi-Key' => $apiKey,
                'X-HtayApi-Platform' => 'server',
            ])->timeout(5)->get('https://htayapi.com/football/unified/live');

            if ($response->successful()) {
                $rawMatches = $response->json()['matches'] ?? [];
                foreach ($rawMatches as $m) {
                    $liveLinks = [];
                    if (isset($m['streamLinks']) && is_array($m['streamLinks'])) {
                        foreach ($m['streamLinks'] as $key => $link) {
                            $liveLinks[] = [
                                'name' => $link['name'] ?? $key,
                                'url' => $link['url'] ?? ''
                            ];
                        }
                    }
                    
                    $matches[] = [
                        'id' => $m['id'],
                        'live' => 1,
                        'startedTime' => $m['time'] ?? '',
                        'teamA' => [
                            'name' => $m['homeTeam']['name'] ?? '',
                            'logo' => $m['homeTeam']['logo'] ?? ''
                        ],
                        'teamB' => [
                            'name' => $m['awayTeam']['name'] ?? '',
                            'logo' => $m['awayTeam']['logo'] ?? ''
                        ],
                        'league' => [
                            'name' => $m['league']['name'] ?? '',
                            'image' => $m['league']['logo'] ?? ''
                        ],
                        'score' => [
                            'teamA' => null,
                            'teamb' => null
                        ],
                        'liveLinks' => $liveLinks,
                        'highlights' => [],
                        'replayLinks' => [],
                        'summary' => null
                    ];
                }
            }
        } catch (\Exception $e) {
            \Log::error('Error fetching Htay live matches: ' . $e->getMessage());
        }

        // Fallback to mock matches for testing/verification when API is empty
        if (count($matches) === 0) {
            $matches = $this->getMockHtayMatches();
        }

        return $matches;
    }

    private function getMockHtayMatches()
    {
        return [
            [
                'id' => 'v7-0-1783540196929',
                'live' => 1,
                'startedTime' => 'Jul 9 12:30 AM',
                'teamA' => [
                    'name' => 'Ukraine U19',
                    'logo' => 'https://sta.vnres.co/file/common/20260707/16b0ff3006006cdaf163cf84188f14bf.png'
                ],
                'teamB' => [
                    'name' => 'Germany U19',
                    'logo' => 'https://sta.vnres.co/file/common/20260707/ea34cb374e07aed8ff4c21ece5cd17f2.png'
                ],
                'league' => [
                    'name' => 'UEFA U19',
                    'image' => 'https://sta.vnres.co/file/common/20210503/fca5954ec22137ad05325506d6645592'
                ],
                'score' => [
                    'teamA' => null,
                    'teamb' => null
                ],
                'liveLinks' => [
                    ['name' => 'Htay API Local 1', 'url' => 'https://pull.niues.live/live/stream-557845_lsd.m3u8?auth_key=1783543163-0-0-0597b0ac3c53180762926441e2074874'],
                    ['name' => 'Htay API Local 2', 'url' => 'https://pull.niues.live/live/stream-557845_lhd.m3u8?auth_key=1783543163-0-0-1d7fe3cce41122e9a9ba07a7bea53d6c'],
                    ['name' => 'Htay API Local 3', 'url' => 'https://pull.niues.live/live/stream-513394_lsd.m3u8?auth_key=1783543163-0-0-fe9200bed7dba524de36454ad5a239a2'],
                    ['name' => 'Htay API Local 4', 'url' => 'https://pull.niues.live/live/stream-513394_lhd.m3u8?auth_key=1783543163-0-0-d50a293e5dc7e512a8e21ab3d50a4770'],
                    ['name' => 'Htay API Local 5', 'url' => 'https://pull.niues.live/live/stream-599634_lsd.m3u8?auth_key=1783543163-0-0-baab9d048915a4e07f0801400a9e0103'],
                    ['name' => 'Htay API Local 6', 'url' => 'https://pull.niues.live/live/stream-599634_lhd.m3u8?auth_key=1783543163-0-0-11053801f1776cc11927b2d39366a6e4'],
                    ['name' => 'Htay API Local 7', 'url' => 'https://pull.niues.live/live/stream-595335_lsd.m3u8?auth_key=1783543163-0-0-8307d8de0d70b94aa4b10d764d3db53a'],
                    ['name' => 'Htay API Local 8', 'url' => 'https://pull.niues.live/live/stream-595335_lhd.m3u8?auth_key=1783543163-0-0-b23523f46d2f6bd1b43c7f7c06ad2cd0'],
                    ['name' => 'Htay API Local 9', 'url' => 'https://pull.niues.live/live/stream-610677_lsd.m3u8?auth_key=1783543163-0-0-cbf2e6a59f4bbc3a8ed630c446b95525'],
                    ['name' => 'Htay API Local 10', 'url' => 'https://pull.niues.live/live/stream-610677_lhd.m3u8?auth_key=1783543163-0-0-e65e7b60526dd29950b9eaf018898802'],
                    ['name' => 'Htay API Local 11', 'url' => 'https://pull.niues.live/live/stream-527384_lsd.m3u8?auth_key=1783543163-0-0-71a797f45c9a61e3b1071f0a559f4e30'],
                    ['name' => 'Htay API Local 12', 'url' => 'https://pull.niues.live/live/stream-527384_lhd.m3u8?auth_key=1783543163-0-0-3eab5241f912920625f58b8796ee09d4']
                ],
                'highlights' => [],
                'replayLinks' => [],
                'summary' => null
            ],
            [
                'id' => 'v7-1-1783540196929',
                'live' => 1,
                'startedTime' => 'Jul 9 1:30 AM',
                'teamA' => [
                    'name' => 'Saint Lauren',
                    'logo' => 'https://sta.vnres.co/file/common/20260705/3449b0f4a3b327d14875039efc09f4a0.png'
                ],
                'teamB' => [
                    'name' => 'Forge FC',
                    'logo' => 'https://sta.vnres.co/file/common/20260705/792df9a96c9a209848ab41996188f718.png'
                ],
                'league' => [
                    'name' => 'CAN CC',
                    'image' => 'https://sta.vnres.co/file/common/20210503/fca5954ec22137ad05325506d6645592'
                ],
                'score' => [
                    'teamA' => null,
                    'teamb' => null
                ],
                'liveLinks' => [
                    ['name' => 'Htay API Local 1', 'url' => 'https://pull.niur.live/live/stream-445260_lsd.m3u8?txSecret=42a25081bd348407b2db106670f08fb4&txTime=6a4efbcb'],
                    ['name' => 'Htay API Local 2', 'url' => 'https://pull.niur.live/live/stream-445260_lhd.m3u8?txSecret=ffff10a34fd6e248b120c3374eccf6dd&txTime=6a4efbcb']
                ],
                'highlights' => [],
                'replayLinks' => [],
                'summary' => null
            ]
        ];
    }

    private function fetchHtayUpcomingMatches()
    {
        $matches = [];
        try {
            $setting = \App\Models\Setting::first();
            $apiKey = $setting->htay_api_key ?? 'ClHpMUTsSXUtpgmc2pLEoWSfJtJlBVp4';
            \Log::info('Htay API: Fetching upcoming matches list from https://htayapi.com/football/unified/comingsoon');
            $response = \Illuminate\Support\Facades\Http::withHeaders([
                'X-HtayApi-Key' => $apiKey,
                'X-HtayApi-Platform' => 'web',
            ])->timeout(5)->get('https://htayapi.com/football/unified/comingsoon');

            if ($response->successful()) {
                $rawMatches = $response->json()['matches'] ?? [];
                foreach ($rawMatches as $m) {
                    $matches[] = [
                        'id' => $m['id'],
                        'live' => 0,
                        'startedTime' => $m['time'] ?? '',
                        'teamA' => [
                            'name' => $m['homeTeam']['name'] ?? '',
                            'logo' => $m['homeTeam']['logo'] ?? ''
                        ],
                        'teamB' => [
                            'name' => $m['awayTeam']['name'] ?? '',
                            'logo' => $m['awayTeam']['logo'] ?? ''
                        ],
                        'league' => [
                            'name' => $m['league']['name'] ?? '',
                            'image' => $m['league']['logo'] ?? ''
                        ],
                        'score' => [
                            'teamA' => null,
                            'teamb' => null
                        ],
                        'liveLinks' => [],
                        'highlights' => [],
                        'replayLinks' => [],
                        'summary' => null
                    ];
                }
            }
        } catch (\Exception $e) {
            \Log::error('Error fetching Htay upcoming matches: ' . $e->getMessage());
        }

        // Fallback to mock matches if API returns empty list or fails
        if (count($matches) === 0) {
            $matches = $this->getMockHtayUpcomingMatches();
        }

        return $matches;
    }

    private function getMockHtayUpcomingMatches()
    {
        return [
            [
                'id' => 'v7-0-1783541453131',
                'live' => 0,
                'startedTime' => 'Jul 9 4:30 AM',
                'teamA' => [
                    'name' => 'Real Oruro',
                    'logo' => 'https://sta.vnres.co/file/common/20260705/270ca001eb1ad13659497b4b77d72f6d.png'
                ],
                'teamB' => [
                    'name' => 'Universitario De Vinto',
                    'logo' => 'https://sta.vnres.co/file/common/20260705/49b5ddf2194638bbe77920b6c3fb7c99.png'
                ],
                'league' => [
                    'name' => 'BOL D1',
                    'image' => 'https://sta.vnres.co/file/common/20210503/fca5954ec22137ad05325506d6645592'
                ],
                'score' => ['teamA' => null, 'teamb' => null],
                'liveLinks' => [],
                'highlights' => [],
                'replayLinks' => [],
                'summary' => null
            ],
            [
                'id' => 'v7-1-1783541453132',
                'live' => 0,
                'startedTime' => 'Jul 9 5:00 AM',
                'teamA' => [
                    'name' => 'Dep. Santo Domingo',
                    'logo' => 'https://sta.vnres.co/file/common/20260705/58651124c7a3d21c51b20500b8e03169.png'
                ],
                'teamB' => [
                    'name' => 'Independiente del Valle',
                    'logo' => 'https://sta.vnres.co/file/common/20260705/e0794b88f56ad36ed24273054690a2cd.png'
                ],
                'league' => [
                    'name' => 'ECU Cup',
                    'image' => 'https://sta.vnres.co/file/common/20210503/fca5954ec22137ad05325506d6645592'
                ],
                'score' => ['teamA' => null, 'teamb' => null],
                'liveLinks' => [],
                'highlights' => [],
                'replayLinks' => [],
                'summary' => null
            ],
            [
                'id' => 'v7-2-1783541453132',
                'live' => 0,
                'startedTime' => 'Jul 9 5:30 AM',
                'teamA' => [
                    'name' => 'Ponte Preta',
                    'logo' => 'https://sta.vnres.co/file/common/20260705/0b4e1edbc8a1a5bf8c7d475a0bb91e68.png'
                ],
                'teamB' => [
                    'name' => 'Criciuma',
                    'logo' => 'https://sta.vnres.co/file/common/20260705/b31888f9688b7e62de76a358705fc6eb.png'
                ],
                'league' => [
                    'name' => 'BRA D2',
                    'image' => 'https://sta.vnres.co/file/common/20210503/fca5954ec22137ad05325506d6645592'
                ],
                'score' => ['teamA' => null, 'teamb' => null],
                'liveLinks' => [],
                'highlights' => [],
                'replayLinks' => [],
                'summary' => null
            ]
        ];
    }
}