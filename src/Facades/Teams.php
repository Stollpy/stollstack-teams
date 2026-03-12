<?php

declare(strict_types=1);

namespace StollStack\Feature\Teams\Facades;

use Illuminate\Support\Facades\Facade;
use StollStack\Feature\Teams\TeamsFeature;

class Teams extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return TeamsFeature::class;
    }
}
