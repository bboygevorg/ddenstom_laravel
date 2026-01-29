<?php

namespace TypiCMS\Modules\Promotions\Http\Controllers;

use Illuminate\View\View;
use TypiCMS\Modules\Core\Http\Controllers\BasePublicController;
use TypiCMS\Modules\Promotions\Models\Promotion;

class PublicController extends BasePublicController
{
    public function index(): View
    {
        $models = Promotion::published()->order()->with('image')->get();

        return view('promotions::public.index')
            ->with(compact('models'));
    }

    public function show($slug): View
    {
        $model = Promotion::published()->whereSlugIs($slug)->firstOrFail();

        return view('promotions::public.show')
            ->with(compact('model'));
    }
}
