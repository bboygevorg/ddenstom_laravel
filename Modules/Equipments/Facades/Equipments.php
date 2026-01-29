<?php

namespace TypiCMS\Modules\Equipments\Facades;

use Illuminate\Support\Facades\Facade;

class Equipments extends Facade
{
    /**
     * Get the registered name of the component.
     *
     * @return string
     */
    protected static function getFacadeAccessor()
    {
        return 'Equipments';
    }
}
