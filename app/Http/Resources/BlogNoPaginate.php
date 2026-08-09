<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class BlogNoPaginate extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     *
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        $date = $this->published_date ? date_create($this->published_date) : $this->created_at;
        return [
            'id' => $this->id,
            'image' => asset(Storage::url($this->image)),
            'title' => $this->title,
            'body' => $this->body,
            'publishedDate' => $date ? $date->format('l d M, Y') : ''
        ];
    }
}
