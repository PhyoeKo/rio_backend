<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Channel extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $appends = ['active_viewers', 'is_full'];

    public function scopeFilter($query, $filter)
    {
        $filter->apply($query);
    }

    /**
     * Get active viewer count from cache
     */
    public function getActiveViewersAttribute()
    {
        $cacheKey = "channel_viewers_{$this->id}";
        $now = time();
        
        try {
            $redis = \Illuminate\Support\Facades\Redis::connection();
            $redis->zremrangebyscore($cacheKey, '-inf', $now - 45);
            return (int) $redis->zcard($cacheKey);
        } catch (\Exception $e) {
            return 0;
        }
    }

    /**
     * Check if channel is currently full
     */
    public function getIsFullAttribute()
    {
        if (empty($this->max_viewers) || $this->max_viewers <= 0) {
            return false;
        }
        // Add a buffer to cover ghost/stuck sessions. e.g. 1000 max -> allows up to ~1300
        $allowedLimit = (int)($this->max_viewers * 1.2) + 100;
        return $this->active_viewers >= $allowedLimit;
    }
}
