<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;

/**
 * @property string $client
 */
trait HasClient
{
    /**
     * Get rows by client
     *
     * @return Builder
     */
    static function byClient(): Builder
    {
        return self::query()->where('client', getClientName());
    }
}
