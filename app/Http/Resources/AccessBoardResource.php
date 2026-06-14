<?php

namespace App\Http\Resources;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AccessBoardResource extends JsonResource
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
            'user_name' => $this->user->name,
            'board_id' => $this->board_id,
            'user_access_id' => $this->user_id,
            'board' => [
                'id'=>$this->board['id'],
                'name'=>$this->board['name'],
                'description'=>$this->board['description'],
                'public'=>$this->board['is_public'],
                'hash'=>$this->board['link_board'],
                'created_at' => Carbon::parse($this->board['created_at'])->format('d.m.Y')
            ]
        ];
    }
}
