<?php

namespace TypiCMS\Modules\Blogs\Facades;

use Illuminate\Support\Facades\Facade;

class Blogs extends Facade
{
    /**
     * Get the registered name of the component.
     *
     * @return string
     */
    protected static function getFacadeAccessor()
    {
        return 'Blogs';
    }
}
