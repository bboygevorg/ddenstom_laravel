<?php

namespace TypiCMS\Modules\Core\Http\Requests;

class MenulinkFormRequest extends AbstractFormRequest
{
    public function rules()
    {
        return [
            'image_id' => 'nullable|integer',
            'menu_id' => 'required|integer',
            'parent_id' => 'nullable|integer',
            'page_id' => 'nullable|integer',
            'section_id' => 'nullable|integer',
            'service_id' => 'nullable|integer',
            'service_section_id' => 'nullable|integer',
            'service_inner_page' => 'boolean',
            'class' => 'nullable|max:255',
            'target' => 'nullable|max:255',
            'title.*' => 'nullable|max:255',
            'status.*' => 'boolean',
            'description.*' => 'nullable',
            'url.*' => 'nullable|url|max:255',
        ];
    }
}
