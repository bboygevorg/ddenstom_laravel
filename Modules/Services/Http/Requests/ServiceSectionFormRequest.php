<?php

namespace TypiCMS\Modules\Services\Http\Requests;

use TypiCMS\Modules\Core\Http\Requests\AbstractFormRequest;
class ServiceSectionFormRequest extends AbstractFormRequest
{
    public function rules()
    {
        return [
            'service_id' => 'required|integer',
            'position' => 'nullable|integer',
            'image_id' => 'nullable|integer',
            'title.*' => 'nullable|max:255',
            'slug.*' => 'nullable|alpha_dash|max:255|required_if:status.*,1|required_with:title.*',
            'status.*' => 'boolean',
            'body.*' => 'nullable',
            'sub_title.*' => 'nullable',
            'summary.*' => 'nullable',
            'gallery_title.*' => 'nullable',
            'gallery_sub_title.*' => 'nullable',
            'doctor_block_title.*' => 'nullable',
            'doctor_block_sub_title.*' => 'nullable',
            'price_block_title.*' => 'nullable',
            'price_block_sub_title.*' => 'nullable',
            'amount.*' => 'nullable',
        ];
    }
}
