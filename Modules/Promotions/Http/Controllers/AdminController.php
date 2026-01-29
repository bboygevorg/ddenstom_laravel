<?php

namespace TypiCMS\Modules\Promotions\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use TypiCMS\Modules\Core\Http\Controllers\BaseAdminController;
use TypiCMS\Modules\Promotions\Exports\Export;
use TypiCMS\Modules\Promotions\Http\Requests\FormRequest;
use TypiCMS\Modules\Promotions\Models\Promotion;

class AdminController extends BaseAdminController
{
    public function index(): View
    {
        return view('promotions::admin.index');
    }

    public function export(Request $request)
    {
        $filename = date('Y-m-d') . ' ' . config('app.name') . ' promotions.xlsx';

        return Excel::download(new Export(), $filename);
    }

    public function create(): View
    {
        $model = new Promotion();

        return view('promotions::admin.create')
            ->with(compact('model'));
    }

    public function edit(promotion $promotion): View
    {
        return view('promotions::admin.edit')
            ->with(['model' => $promotion]);
    }

    public function store(FormRequest $request): RedirectResponse
    {
        $promotion = Promotion::create($request->validated());

        return $this->redirect($request, $promotion)
            ->withMessage(__('Item successfully created.'));
    }

    public function update(promotion $promotion, FormRequest $request): RedirectResponse
    {
        $promotion->update($request->validated());

        return $this->redirect($request, $promotion)
            ->withMessage(__('Item successfully updated.'));
    }
}
