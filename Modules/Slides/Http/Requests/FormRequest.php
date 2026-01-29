<?php

namespace TypiCMS\Modules\Slides\Http\Requests;

use TypiCMS\Modules\Core\Http\Requests\AbstractFormRequest;

class FormRequest extends AbstractFormRequest
{
    public function rules()
    {
        return [
            'url.*' => 'nullable|url|max:255',
            'image_id' => 'nullable|integer',
            'page_id' => 'nullable|integer',
            'title.*' => 'nullable',
            'status.*' => 'boolean',
            'body.*' => 'nullable',
            'sticker_title.*' => 'nullable',
            'sticker_tag.*' => 'nullable',
        ];
    }
}
