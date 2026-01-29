<?php

namespace TypiCMS\Modules\Works\Http\Controllers;

use Illuminate\View\View;
use TypiCMS\Modules\Core\Http\Controllers\BasePublicController;
use TypiCMS\Modules\Works\Models\Work;

class PublicController extends BasePublicController
{
    public function index(): View
    {
        $models = Work::published()->order()->with('image')->get();

        return view('works::public.index')
            ->with(compact('models'));
    }

    public function show($slug): View
    {
        $model = Work::published()->whereSlugIs($slug)->firstOrFail();

        return view('works::public.show')
            ->with(compact('model'));
    }
}
