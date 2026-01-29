<?php

namespace TypiCMS\Modules\Doctors\Http\Controllers;

use Illuminate\View\View;
use TypiCMS\Modules\Core\Http\Controllers\BasePublicController;
use TypiCMS\Modules\Doctors\Models\Doctor;

class PublicController extends BasePublicController
{
    public function index(): View
    {
        $models = Doctor::published()->order()->with('image')->get();

        return view('doctors::public.index')
            ->with(compact('models'));
    }

    public function show($slug): View
    {
        $model = Doctor::published()->whereSlugIs($slug)->firstOrFail();

        return view('doctors::public.show')
            ->with(compact('model'));
    }
}
