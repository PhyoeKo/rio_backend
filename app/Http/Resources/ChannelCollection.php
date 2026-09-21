<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class ChannelCollection extends ResourceCollection
{
    /**
     * Transform the resource collection into an array.
     *
     * @return array<int|string, mixed>
     */

    public function __construct($resource)
    {
        // $resource = $resource->getCollection();

        parent::__construct($resource);
    }

    public function toArray($request)
    {
        return $this->collection->map(function ($item) {
            return [
                'id' => $item->id,
                'image' => !empty($item->image) ? (str_starts_with($item->image, 'http') ? $item->image : asset(\Illuminate\Support\Facades\Storage::url($item->image))) : '',
                'name' => $item->name,
                'link' => $item->url,
                'max_viewers' => (int) ($item->max_viewers ?? 0),
                'active_viewers' => (int) $item->active_viewers,
                'is_full' => (bool) $item->is_full,
            ];
        });
    }
}
