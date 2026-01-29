<?php

namespace TypiCMS\Modules\Blogs\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use TypiCMS\Modules\Core\Http\Controllers\BaseAdminController;
use TypiCMS\Modules\Blogs\Exports\Export;
use TypiCMS\Modules\Blogs\Http\Requests\FormRequest;
use TypiCMS\Modules\Blogs\Models\Blog;

class AdminController extends BaseAdminController
{
    public function index(): View
    {
        return view('blogs::admin.index');
    }

    public function export(Request $request)
    {
        $filename = date('Y-m-d') . ' ' . config('app.name') . ' blogs.xlsx';

        return Excel::download(new Export(), $filename);
    }

    public function create(): View
    {
        $model = new Blog();

        return view('blogs::admin.create')
            ->with(compact('model'));
    }

    public function edit(blog $blog): View
    {
        return view('blogs::admin.edit')
            ->with(['model' => $blog]);
    }

    public function store(FormRequest $request): RedirectResponse
    {
        $blog = Blog::create($request->validated());

        return $this->redirect($request, $blog)
            ->withMessage(__('Item successfully created.'));
    }

    public function update(blog $blog, FormRequest $request): RedirectResponse
    {
        $blog->update($request->validated());

        return $this->redirect($request, $blog)
            ->withMessage(__('Item successfully updated.'));
    }
}
