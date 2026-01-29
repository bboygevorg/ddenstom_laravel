{!! BootForm::open()->action(route($lang . '::store-contact'))->multipart()->id('contactForm') !!}
{!! Honeypot::generate('my_name', 'my_time') !!}
{!! BootForm::hidden('locale')->value(isset($model->locale) ? $model->locale : config('app.locale')) !!}
<div id="contact_us_id"></div>
<div class="form_fields">
    <div class="field_block">
        <label>
            <input type="text" name="name" autocomplete="off" maxlength="50" data-validation="required" />
            <span class="field_name">@lang('What is your name?')</span>
        </label>
        <span class="error_hint">@lang('mandatory field')</span>
    </div>
    <div class="field_block">
        <label>
            <input type="text" name="email" autocomplete="off" maxlength="50" data-validation="email" />
            <span class="field_name">@lang('What is your email address?')</span>
        </label>
        <span class="error_hint">
            <span class="standard_hint">@lang('mandatory field')</span>
            <span class="individual_hint">@lang('wrong email')</span>
        </span>
    </div>
    <div class="field_block">
        <label>
            <input type="text" name="phone" autocomplete="off" maxlength="15" placeholder="+7 890 345 43 56"
                oninput="this.value=this.value.replace(/[^+0-9]/g,'');" data-validation="required" />
            <span class="field_name">@lang('What is your telephone number?')</span>
        </label>
        <span class="error_hint">@lang('mandatory field')</span>
    </div>
    <div class="field_block">
        <label>
            <input type="text" name="subject" autocomplete="off" maxlength="50" data-validation="required" />
            <span class="field_name">@lang("What's the problem?")</span>
        </label>
        <span class="error_hint">@lang('mandatory field')</span>
    </div>
    <div class="field_block">
        <label>
            <textarea name="message" autocomplete="off" data-validation="required" maxlength="500"></textarea>
            <span class="field_name">@lang('Write your message here')</span>
        </label>
        <span class="error_hint">@lang('mandatory field')</span>
    </div>
   
        <div class="btn_block">
            <div class="terms_agree">
                <label>
                    <input type="checkbox" data-validation="required" name="privacy_policy_accepted" value="1" />
                    <span class="check_btn">@lang('I have read and accept')
                     @if (config('typicms.terms_url'))
                        <a href="{{ config('typicms.terms_url') }}" target="_blank">@lang('Terms of Service')</a>
                        @if (config('typicms.privacy_url'))
                            @lang('and') <a href="{{ config('typicms.privacy_url') }}"
                                target="_blank">@lang('Privacy Policy')</a>
                        @endif
                         @endif
                    </span>
                </label>
                <span class="error_hint">@lang('You must accept our terms of service and privacy policy')</span>
            </div>
   
    <button class="primary_btn" aria-label="@lang('Send')" id="submitBtn"
        type="submit">@lang('Send')</button>
</div>
{!! BootForm::close() !!}
{!!  GoogleReCaptchaV3::renderOne('contact_us_id','contact_us') !!}
@push('js')
    <script>
        document.addEventListener("DOMContentLoaded", function() {

            var submitBtn = document.getElementById('submitBtn');
            if (submitBtn) {
                submitBtn.addEventListener('click', function() {
                    setTimeout(function() {
                        var form = document.getElementById('contactForm');
                        var labelsWithError = form.querySelectorAll('label.error');
                        if (form) {
                            if (labelsWithError.length <= 0) {
                                submitBtn.classList.add('loading');
                            }
                        }
                    }, 1000);
                });
            }

        });
    </script>
@endpush