<?php

namespace TypiCMS\Modules\Promotions\Facades;

use Illuminate\Support\Facades\Facade;

class Promotions extends Facade
{
    /**
     * Get the registered name of the component.
     *
     * @return string
     */
    protected static function getFacadeAccessor()
    {
        return 'Promotions';
    }
}
