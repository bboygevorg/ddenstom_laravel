<?php

namespace TypiCMS\Modules\Equipments\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use TypiCMS\Modules\Core\Http\Controllers\BaseAdminController;
use TypiCMS\Modules\Equipments\Exports\Export;
use TypiCMS\Modules\Equipments\Http\Requests\FormRequest;
use TypiCMS\Modules\Equipments\Models\Equipment;

class AdminController extends BaseAdminController
{
    public function index(): View
    {
        return view('equipments::admin.index');
    }

    public function export(Request $request)
    {
        $filename = date('Y-m-d') . ' ' . config('app.name') . ' equipments.xlsx';

        return Excel::download(new Export(), $filename);
    }

    public function create(): View
    {
        $model = new Equipment();

        return view('equipments::admin.create')
            ->with(compact('model'));
    }

    public function edit(equipment $equipment): View
    {
        return view('equipments::admin.edit')
            ->with(['model' => $equipment]);
    }

    public function store(FormRequest $request): RedirectResponse
    {
        $equipment = Equipment::create($request->validated());

        return $this->redirect($request, $equipment)
            ->withMessage(__('Item successfully created.'));
    }

    public function update(equipment $equipment, FormRequest $request): RedirectResponse
    {
        $equipment->update($request->validated());

        return $this->redirect($request, $equipment)
            ->withMessage(__('Item successfully updated.'));
    }
}
