<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BoardObject extends Model
{
    protected $fillable = [
        'client',
        'type',
        'x',
        'y',
        'width',
        'height',
        'rotation',
        'text',
        'image_url',
        'path',
        'color',
        'stroke_width',
        'user_id',
        'board_id'
    ];

    protected $casts = [
        'path' => 'array',
    ];

    /**
     * @return BelongsTo
     */
    public function board()
    {
        return $this->belongsTo(Board::class, 'board_id');
    }
}
