<?php

namespace TypiCMS\Modules\Works\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use TypiCMS\Modules\Core\Http\Controllers\BaseAdminController;
use TypiCMS\Modules\Works\Exports\Export;
use TypiCMS\Modules\Works\Http\Requests\FormRequest;
use TypiCMS\Modules\Works\Models\Work;

class AdminController extends BaseAdminController
{
    public function index(): View
    {
        return view('works::admin.index');
    }

    public function export(Request $request)
    {
        $filename = date('Y-m-d') . ' ' . config('app.name') . ' works.xlsx';

        return Excel::download(new Export(), $filename);
    }

    public function create(): View
    {
        $model = new Work();

        return view('works::admin.create')
            ->with(compact('model'));
    }

    public function edit(work $work): View
    {
        return view('works::admin.edit')
            ->with(['model' => $work]);
    }

    public function store(FormRequest $request): RedirectResponse
    {
        $work = Work::create($request->validated());

        return $this->redirect($request, $work)
            ->withMessage(__('Item successfully created.'));
    }

    public function update(work $work, FormRequest $request): RedirectResponse
    {
        $work->update($request->validated());

        return $this->redirect($request, $work)
            ->withMessage(__('Item successfully updated.'));
    }
}
