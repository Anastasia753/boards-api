<?php

namespace App\Http\Resources;

use App\Models\BoardLike;
use Carbon\Carbon;
use Illuminate\Container\Attributes\Auth;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BoardIndexResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $isLiked = $this->boardLikes->contains('is_liked', true)
            ? true : false;
        $like_count = $this->boardLikes->contains('is_liked', true)
            ? $this->boardLikes->count()
            : 0;
        return [
            'id'=>$this->id,
            'name'=>$this->name,
            'description'=>$this->description,
            'public'=>$this->is_public,
            'hash'=>$this->link_board,
            'user_name'=>$this->user->name,
            'is_liked'=>$isLiked,
            'like_count'=>$like_count,
            'created_at' => Carbon::parse($this->created_at)->format('d.m.Y')
        ];
    }
}
