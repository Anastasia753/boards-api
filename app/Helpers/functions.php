<?php

/**
 * Get client name
 *
 * @return array|string|null
 */
function getClientName(): array|string|null
{
    return request()->header('ClientId', request()->input('client', ''));
}
