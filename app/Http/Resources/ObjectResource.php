<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ObjectResource extends JsonResource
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
            'type' => $this->type,
            'x' => $this->x,
            'y' => $this->y,
            'width' => $this->width,
            'height' => $this->height,
            'rotation' => $this->rotation,
            'image_url' => $this->image_url ? "https://zxphmgy-m2/storage/$this->image_url" : null,
            'board_id' => $this->board_id,
            'user_id' => $this->user_id,
            'text' => $this->text,
            'path' => $this->path,
            'color' => $this->color,
            'stroke_width' => $this->stroke_width,
        ];
    }
}
