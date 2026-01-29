<?php

namespace TypiCMS\Modules\Services\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use TypiCMS\Modules\Services\Http\Requests\ServiceSectionFormRequest;
use TypiCMS\Modules\Services\Models\Service;
use TypiCMS\Modules\Services\Models\ServiceSection;
use TypiCMS\Modules\Core\Http\Controllers\BaseAdminController;

class ServiceSectionsAdminController extends BaseAdminController
{
    public function create(Service $service): View
    {
        $model = new ServiceSection();

        return view('services::admin.create-section')
            ->with(compact('model', 'service'));
    }

    public function edit(Service $service, ServiceSection $section): View
    {
        return view('services::admin.edit-section')
            ->with([
                'model' => $section,
                'service' => $service,
            ]);
    }

    public function store(Service $service, ServiceSectionFormRequest $request): RedirectResponse
    {
        $section = ServiceSection::create($request->validated());
        $section->doctors()->sync(json_decode($request->input('doctorIds', [])));
        return $this->redirect($request, $section)
            ->withMessage(__('Item successfully created.'));
    }

    public function update(Service $service, ServiceSection $section, ServiceSectionFormRequest $request): RedirectResponse
    {
        $section->update($request->validated());
        $section->doctors()->sync(json_decode($request->input('doctorIds', [])));
        return $this->redirect($request, $section)
            ->withMessage(__('Item successfully updated.'));
    }
}
