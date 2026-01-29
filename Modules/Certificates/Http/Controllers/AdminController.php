<?php

namespace TypiCMS\Modules\Certificates\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use TypiCMS\Modules\Core\Http\Controllers\BaseAdminController;
use TypiCMS\Modules\Certificates\Exports\Export;
use TypiCMS\Modules\Certificates\Http\Requests\FormRequest;
use TypiCMS\Modules\Certificates\Models\Certificate;
use TypiCMS\Modules\Doctors\Models\Doctor;

class AdminController extends BaseAdminController
{
    public function index(): View
    {
        return view('certificates::admin.index');
    }

    public function create(Doctor $doctor): View
    {
        $model = new Certificate();

        return view('certificates::admin.create')
            ->with(compact('model','doctor'));
    }

    public function edit(Doctor $doctor,Certificate $certificate): View
    {
        return view('certificates::admin.edit')
            ->with(['model' => $certificate, 'doctor' => $doctor]);
    }

    public function store(Doctor $doctor,FormRequest $request): RedirectResponse
    {
        $certificate = Certificate::create($request->validated());

        return $this->redirect($request, $certificate)
            ->withMessage(__('Item successfully created.'));
    }

    public function update(Doctor $doctor,Certificate $certificate, FormRequest $request): RedirectResponse
    {
        $certificate->update($request->validated());

        return $this->redirect($request, $certificate)
            ->withMessage(__('Item successfully updated.'));
    }
}
