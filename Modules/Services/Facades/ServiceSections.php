<?php

namespace TypiCMS\Modules\Services\Facades;

use Illuminate\Support\Facades\Facade;

class ServiceSections extends Facade
{
    /**
     * Get the registered name of the component.
     *
     * @return string
     */
    protected static function getFacadeAccessor()
    {
        return 'ServiceSections';
    }
}
