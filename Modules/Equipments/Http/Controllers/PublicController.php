<?php

namespace TypiCMS\Modules\Equipments\Http\Controllers;

use Illuminate\View\View;
use TypiCMS\Modules\Core\Http\Controllers\BasePublicController;
use TypiCMS\Modules\Equipments\Models\Equipment;

class PublicController extends BasePublicController
{
    public function index(): View
    {
        $models = Equipment::published()->order()->with('image')->get();
        $templateDir = 'pages::' . config('typicms.template_dir', 'public') . '.';
        return view('equipments::public.index')
            ->with(compact('models','templateDir'));
    }
}
