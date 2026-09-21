<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\ChannelService;
use App\Http\Resources\ChannelCollection;

class ChannelController extends Controller
{
    public function __construct(ChannelService $channel)
    {
        $this->channel = $channel;
    }

    public function index()
    {
        $res = $this->channel->index();
        return resSuccess(new ChannelCollection($res));
    }

    public function clickChannel($id)
    {
        $channel = \App\Models\Channel::findOrFail($id);
        
        \App\Models\ClickLog::create([
            'log_type' => 'channel_click',
            'item_id' => $channel->id,
            'item_name' => $channel->name ?? 'Untitled Channel',
            'ip_address' => request()->ip()
        ]);
        
        return resSuccess(null, 200, 'Click logged successfully.');
    }

    /**
     * Join channel stream (check concurrency limit)
     */
    public function join(Request $request, $id)
    {
        $channel = \App\Models\Channel::findOrFail($id);
        $sessionId = $request->input('session_id') ?: \Illuminate\Support\Str::uuid()->toString();

        $cacheKey = "channel_viewers_{$id}";
        $now = time();
        $redis = \Illuminate\Support\Facades\Redis::connection();

        // Prune expired viewers (> 45s)
        $redis->zremrangebyscore($cacheKey, '-inf', $now - 45);
        $activeCount = $redis->zcard($cacheKey);

        // Check if limit is reached (only if current user is not already active)
        $isExisting = $redis->zscore($cacheKey, $sessionId) !== false;
        
        // Add a buffer to cover ghost/stuck sessions. e.g. 1000 max -> allows up to ~1300
        $allowedLimit = $channel->max_viewers > 0 ? (int)($channel->max_viewers * 1.2) + 100 : 0;
        
        if (!$isExisting && $channel->max_viewers > 0 && $activeCount >= $allowedLimit) {
            return response()->json([
                'status' => 'error',
                'message' => 'လောလောဆယ် ကြည့်ရှုသူဦးရေ ကန့်သတ်ချက် ပြည့်နေပါသည် (' . $channel->max_viewers . '/' . $channel->max_viewers . ')။ ခေတ္တစောင့်ဆိုင်းပြီး ပြန်လည်ကြိုးစားပါ။',
                'is_full' => true,
                'active_viewers' => $activeCount,
                'max_viewers' => $channel->max_viewers
            ], 429);
        }

        // Register / refresh session
        $redis->zadd($cacheKey, $now, $sessionId);
        $redis->expire($cacheKey, 120);

        if (!$isExisting) {
            $activeCount++;
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Joined channel stream.',
            'session_id' => $sessionId,
            'active_viewers' => $activeCount,
            'max_viewers' => $channel->max_viewers,
            'stream_url' => $channel->url
        ]);
    }

    /**
     * Heartbeat to keep session alive
     */
    public function heartbeat(Request $request, $id)
    {
        $sessionId = $request->input('session_id');
        if (!$sessionId) {
            return response()->json(['status' => 'error', 'message' => 'session_id is required'], 400);
        }

        $cacheKey = "channel_viewers_{$id}";
        $now = time();
        $redis = \Illuminate\Support\Facades\Redis::connection();

        $redis->zremrangebyscore($cacheKey, '-inf', $now - 45);
        $redis->zadd($cacheKey, $now, $sessionId);
        $redis->expire($cacheKey, 120);
        
        $activeCount = $redis->zcard($cacheKey);

        return response()->json([
            'status' => 'success',
            'active_viewers' => $activeCount
        ]);
    }

    /**
     * Leave channel stream
     */
    public function leave(Request $request, $id)
    {
        $sessionId = $request->input('session_id');
        $cacheKey = "channel_viewers_{$id}";
        $redis = \Illuminate\Support\Facades\Redis::connection();

        if ($sessionId) {
            $redis->zrem($cacheKey, $sessionId);
        }

        $activeViewers = $redis->zcard($cacheKey) ?: 0;

        return response()->json([
            'status' => 'success',
            'message' => 'Left stream successfully.',
            'active_viewers' => $activeViewers
        ]);
    }
}
