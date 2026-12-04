<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MediaResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'api_source' => $this->api_source,
            'type' => $this->type,
            'external_id' => $this->external_id,
            'title' => $this->title,
            'description' => $this->description,
            'image_url' => $this->image_url,
            'release_date' => $this->release_date?->toDateString(),
        ];
    }
}
