<?php

namespace TypiCMS\Modules\Services\Http\Controllers;

use Illuminate\View\View;
use TypiCMS\Modules\Core\Http\Controllers\BasePublicController;
use TypiCMS\Modules\Services\Models\Service;
use TypiCMS\Modules\Services\Models\ServiceSection;
use TypiCMS\Modules\Core\Models\Menulink;

class PublicController extends BasePublicController
{
    public function index(): View
    {
        $models = Service::published()->order()->with('image')->get();

        return view('services::public.index')
            ->with(compact('models'));
    }

    public function show($slug): View
    {
        $model = Service::published()->whereSlugIs($slug)->firstOrFail();
        return view('services::public.show')
            ->with(compact('model'));
    }

    public function showSection($slug,$section): View
    {
        $model = ServiceSection::published()->whereSlugIs($section)->firstOrFail();
        $similarAndPrices = ServiceSection::published()->where('service_id',$model->service_id)->where('id', '!=', $model->id)->get();
        return view('services::public.show-sub')
            ->with(compact('model','similarAndPrices'));
    }
}
