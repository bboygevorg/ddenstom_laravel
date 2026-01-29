<?php

namespace TypiCMS\Modules\Blogs\Http\Controllers;

use Illuminate\View\View;
use TypiCMS\Modules\Core\Http\Controllers\BasePublicController;
use TypiCMS\Modules\Blogs\Models\Blog;

class PublicController extends BasePublicController
{
    public function index(): View
    {
        $models = Blog::published()->order()->with('image')->get();

        return view('blogs::public.index')
            ->with(compact('models'));
    }
}
