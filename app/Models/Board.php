<?php

namespace App\Models;

use App\Traits\HasClient;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Board extends Model
{
    use HasClient;

    protected $fillable = [
        'client',
        'name',
        'description',
        'is_public',
        'link_board',
        'user_id'
    ];

    protected $casts = [
        'created_at' => 'datetime:d.m.Y',
    ];

    /**
     * @return BelongsTo
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * @return HasMany
     */
    public function boardLikes(): HasMany
    {
        return $this->hasMany(BoardLike::class, 'board_id', 'id');
    }

    /**
     * @return HasMany
     */
    public function objects(): HasMany
    {
        return $this->hasMany(BoardObject::class, 'board_id', 'id');
    }

    /**
     * @param $query
     * @return mixed
     */
    public function scopeForClient($query)
    {
        return $query->where('client', getClientName());
    }

    public function invitedUsers(): HasMany
    {
        return $this->hasMany(BoardAccess::class, 'board_id', 'id');
    }
}
