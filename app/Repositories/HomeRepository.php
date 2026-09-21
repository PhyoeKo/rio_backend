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
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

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
        // Cache DB data for 5 minutes (banners, leagues, channels, blogs change rarely)
        $blogs = Cache::remember('home_blogs', 300, function () {
            return $this->blogRepo->getLimit(5);
        });
        $banners = Cache::remember('home_banners', 300, function () {
            return $this->bannerRepo->index();
        });
        $leagues = Cache::remember('home_leagues', 300, function () {
            return $this->leagueRepo->index();
        });
        // Live channels: fetch directly so real-time active_viewers count is dynamic
        $channels = $this->channelRepo->index();

        $setting = Cache::remember('home_setting', 300, function () {
            return \App\Models\Setting::first();
        });

        // Fetch API matches with 60-second cache (live data changes frequently)
        $matchData = $this->fetchMatchesCached();

        $data = [
            'htayApiKey' => !empty($setting->htay_api_key) ? $setting->htay_api_key : 'ClHpMUTsSXUtpgmc2pLEoWSfJtJlBVp4',
            'banners' => new BannerCollection($banners),
            'leagues' => new LeagueCollection($leagues),
            'nowPlayingMatches' => $matchData['live'],
            'upComingMatches' => $matchData['upcoming'],
            'liveChannels' => new ChannelCollection($channels),
            'latestNews' => new BlogNoPaginateCollection($blogs),
            'floatingButtons' => [
                [
                    'label' => $setting->btn1_label ?? 'SBOTOP အကောင့်ဖွင့်ရန်',
                    'url' => $setting->btn1_url ?? 'https://thesbo.live/footballinburmaMM',
                    'enabled' => (bool)($setting->btn1_enabled ?? true),
                    'type' => 'link'
                ],
                [
                    'label' => $setting->btn2_label ?? 'မုန့်ဖိုးပေးရန်',
                    'url' => $setting->btn2_url ?? 'https://motephoe.com/live/nolan2026',
                    'enabled' => (bool)($setting->btn2_enabled ?? true),
                    'type' => 'link'
                ],
                [
                    'label' => $setting->btn3_label ?? 'Telegram',
                    'url' => $setting->btn3_telegram_id ? 'https://t.me/' . ltrim($setting->btn3_telegram_id, '@') : '',
                    'enabled' => (bool)($setting->btn3_enabled ?? false),
                    'type' => 'telegram'
                ]
            ]
        ];
        return $data;
    }

    /**
     * Return matches from server cache ONLY.
     *
     * The background command `php artisan htay:fetch` (runs every minute via scheduler)
     * is responsible for fetching from HtayAPI and keeping the cache fresh.
     *
     * This method NEVER calls HtayAPI directly, so:
     *  - User requests are always instant
     *  - HtayAPI timeouts/failures NEVER cause 500 errors for users
     *  - Even if HtayAPI is completely down, we return the last known data
     */
    private function fetchMatchesCached(): array
    {
        $live     = Cache::get(\App\Console\Commands\FetchHtayMatches::LIVE_KEY,     []);
        $upcoming = Cache::get(\App\Console\Commands\FetchHtayMatches::UPCOMING_KEY, []);

        return [
            'live'     => $live,
            'upcoming' => $upcoming,
        ];
    }

    private function fetchHtayMatchesFresh()
    {
        $setting = Cache::remember('home_setting', 300, function () {
            return \App\Models\Setting::first();
        });
        $apiKey = !empty($setting->htay_api_key) ? $setting->htay_api_key : 'ClHpMUTsSXUtpgmc2pLEoWSfJtJlBVp4';

        $liveMatches = [];
        $upcomingMatches = [];

        try {
            // Run both API calls concurrently
            $responses = Http::pool(fn ($pool) => [
                $pool->as('live')
                    ->withHeaders([
                        'X-HtayApi-Key' => $apiKey,
                        'X-HtayApi-Platform' => 'server',
                    ])
                    ->timeout(10)
                    ->get('https://htayapi.com/football/unified/live'),
                $pool->as('upcoming')
                    ->withHeaders([
                        'X-HtayApi-Key' => $apiKey,
                        'X-HtayApi-Platform' => 'web',
                    ])
                    ->timeout(10)
                    ->get('https://htayapi.com/football/unified/comingsoon'),
            ]);

            // CRITICAL FIX: Http::pool() returns a GuzzleHttp Exception object (not a Response)
            // when a request fails/times out. We MUST check with instanceof before calling ->successful()
            // to prevent "Call to undefined method ConnectException::successful()" crashes.

            // Process live matches
            $liveResponse = $responses['live'] ?? null;
            if ($liveResponse instanceof \Illuminate\Http\Client\Response && $liveResponse->successful()) {
                $rawMatches = $liveResponse->json()['matches'] ?? [];
                foreach ($rawMatches as $m) {
                    $liveLinks = [];
                    // New unified API uses streams[] array
                    if (isset($m['streams']) && is_array($m['streams'])) {
                        foreach ($m['streams'] as $stream) {
                            if (isset($stream['url'])) {
                                $liveLinks[] = [
                                    'name' => $stream['name'] ?? 'Stream',
                                    'url' => $stream['url']
                                ];
                            }
                        }
                    }
                    // Fallback: old v7 format used streamLinks object
                    if (count($liveLinks) === 0 && isset($m['streamLinks']) && is_array($m['streamLinks'])) {
                        foreach ($m['streamLinks'] as $key => $link) {
                            $liveLinks[] = [
                                'name' => $link['name'] ?? $key,
                                'url' => $link['url'] ?? ''
                            ];
                        }
                    }

                    $liveMatches[] = [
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
                            'teamA' => $m['homeTeam']['score'] ?? null,
                            'teamb' => $m['awayTeam']['score'] ?? null
                        ],
                        'liveLinks' => $liveLinks,
                        'highlights' => [],
                        'replayLinks' => [],
                        'summary' => null
                    ];
                }
            } elseif (!($liveResponse instanceof \Illuminate\Http\Client\Response)) {
                \Log::warning('Htay live API pool request failed (network/timeout): ' . ($liveResponse ? get_class($liveResponse) : 'null'));
            }

            // Process upcoming matches
            $upcomingResponse = $responses['upcoming'] ?? null;
            if ($upcomingResponse instanceof \Illuminate\Http\Client\Response && $upcomingResponse->successful()) {
                $rawMatches = $upcomingResponse->json()['matches'] ?? [];
                foreach ($rawMatches as $m) {
                    $upcomingMatches[] = [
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
            } elseif (!($upcomingResponse instanceof \Illuminate\Http\Client\Response)) {
                \Log::warning('Htay upcoming API pool request failed (network/timeout): ' . ($upcomingResponse ? get_class($upcomingResponse) : 'null'));
            }
        } catch (\Exception $e) {
            \Log::error('Error fetching Htay matches: ' . $e->getMessage());
        }

        return [
            'live' => $liveMatches,
            'upcoming' => $upcomingMatches,
        ];
    }

    private function fetchReaderHubMatchesFresh()
    {
        $liveMatches = [];
        $upcomingMatches = [];

        try {
            $response = Http::timeout(20)->get('https://readerhub.x10.mx/Dashboard/proxy.php?key=d5656ce6e41ce042654c97508448b9a8');
            
            if ($response->successful()) {
                $data = $response->json();
                
                if (isset($data['football_sources']) && is_array($data['football_sources'])) {
                    foreach ($data['football_sources'] as $source) {
                        if (isset($source['data']) && is_array($source['data'])) {
                            foreach ($source['data'] as $leagueData) {
                                $league = [
                                    'name' => $leagueData['name'] ?? '',
                                    'image' => $leagueData['logo_url'] ?? ''
                                ];

                                if (isset($leagueData['matches']) && is_array($leagueData['matches'])) {
                                    foreach ($leagueData['matches'] as $m) {
                                        $liveLinks = [];
                                        if (isset($m['links']) && is_array($m['links'])) {
                                            foreach ($m['links'] as $link) {
                                                if (!empty($link['url'])) {
                                                    $liveLinks[] = [
                                                        'name' => $link['name'] ?? 'Stream',
                                                        'url' => $link['url'],
                                                        'drm_type' => $link['drm_type'] ?? null,
                                                        'license_key' => $link['license_key'] ?? null
                                                    ];
                                                }
                                            }
                                        }

                                        $scoreStr = $m['score'] ?? null;
                                        $teamAScore = null;
                                        $teamBScore = null;
                                        if (is_string($scoreStr) && strpos($scoreStr, '-') !== false) {
                                            $parts = explode('-', $scoreStr);
                                            $teamAScore = trim($parts[0]);
                                            $teamBScore = trim($parts[1]);
                                        }

                                        $matchData = [
                                            'id' => $m['id'],
                                            'live' => !empty($m['is_live']) ? 1 : 0,
                                            'startedTime' => $m['start_at'] ?? '',
                                            'teamA' => [
                                                'name' => $m['home_team']['name'] ?? '',
                                                'logo' => $m['home_team']['logo_url'] ?? ''
                                            ],
                                            'teamB' => [
                                                'name' => $m['away_team']['name'] ?? '',
                                                'logo' => $m['away_team']['logo_url'] ?? ''
                                            ],
                                            'league' => $league,
                                            'score' => [
                                                'teamA' => $teamAScore,
                                                'teamb' => $teamBScore
                                            ],
                                            'liveLinks' => $liveLinks,
                                            'highlights' => [],
                                            'replayLinks' => [],
                                            'summary' => null
                                        ];

                                        if (!empty($m['is_live'])) {
                                            $liveMatches[] = $matchData;
                                        } else {
                                            $upcomingMatches[] = $matchData;
                                        }
                                    }
                                }
                            }
                        }
                    }
                }
            }
        } catch (\Exception $e) {
            \Log::error('Error fetching ReaderHub matches: ' . $e->getMessage());
        }

        return [
            'live' => $liveMatches,
            'upcoming' => $upcomingMatches,
        ];
    }
}