<?php

namespace TypiCMS\Modules\Contacts\Http\Requests;

use TypiCMS\Modules\Core\Http\Requests\AbstractFormRequest;
use TimeHunter\LaravelGoogleReCaptchaV3\Validations\GoogleReCaptchaV3ValidationRule;
class FormRequest extends AbstractFormRequest
{
    public function rules()
    {
        return [
            'email' => 'required|email:rfc,dns|max:255',
            'locale' => 'required|max:5',
            'name' => 'required|max:255',
            'message' => 'required',
             'subject'=> 'required',
            'phone' => 'required',
            'privacy_policy_accepted' => 'accepted',
            'my_name' => 'honeypot',
            'my_time' => 'required|honeytime:5',
            'g-recaptcha-response' => [new GoogleReCaptchaV3ValidationRule('contact_us')]
        ];
    }
}
