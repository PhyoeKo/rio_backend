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
}
