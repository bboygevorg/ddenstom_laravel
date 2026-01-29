<?php

namespace TypiCMS\Modules\Doctors\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use TypiCMS\Modules\Core\Http\Controllers\BaseAdminController;
use TypiCMS\Modules\Doctors\Exports\Export;
use TypiCMS\Modules\Doctors\Http\Requests\FormRequest;
use TypiCMS\Modules\Doctors\Models\Doctor;

class AdminController extends BaseAdminController
{
    public function index(): View
    {
        return view('doctors::admin.index');
    }

    public function export(Request $request)
    {
        $filename = date('Y-m-d') . ' ' . config('app.name') . ' doctors.xlsx';

        return Excel::download(new Export(), $filename);
    }

    public function create(): View
    {
        $model = new Doctor();

        return view('doctors::admin.create')
            ->with(compact('model'));
    }

    public function edit(doctor $doctor): View
    {
        return view('doctors::admin.edit')
            ->with(['model' => $doctor]);
    }

    public function store(FormRequest $request): RedirectResponse
    {
        $doctor = Doctor::create($request->validated());

        return $this->redirect($request, $doctor)
            ->withMessage(__('Item successfully created.'));
    }

    public function update(doctor $doctor, FormRequest $request): RedirectResponse
    {
        $doctor->update($request->validated());

        return $this->redirect($request, $doctor)
            ->withMessage(__('Item successfully updated.'));
    }
}
