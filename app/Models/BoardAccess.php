<?php

namespace App\Models;

use App\Traits\HasClient;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BoardAccess extends Model
{
    use HasClient;
    protected $fillable = [
        'client',
        'access_edit',
        'user_access_id',
        'user_id',
        'board_id'
    ];

    /**
     * @return BelongsTo
     */
    public function board()
    {
        return $this->belongsTo(Board::class, 'board_id');
    }

    /**
     * @return BelongsTo
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
