<?php echo BootForm::open()->action(route($lang . '::store-contact'))->multipart()->id('contactForm'); ?>

<?php echo Honeypot::generate('my_name', 'my_time'); ?>

<?php echo BootForm::hidden('locale')->value(isset($model->locale) ? $model->locale : config('app.locale')); ?>

<div id="contact_us_id"></div>
<div class="form_fields">
    <div class="field_block">
        <label>
            <input type="text" name="name" autocomplete="off" maxlength="50" data-validation="required" />
            <span class="field_name"><?php echo app('translator')->get('What is your name?'); ?></span>
        </label>
        <span class="error_hint"><?php echo app('translator')->get('mandatory field'); ?></span>
    </div>
    <div class="field_block">
        <label>
            <input type="text" name="email" autocomplete="off" maxlength="50" data-validation="email" />
            <span class="field_name"><?php echo app('translator')->get('What is your email address?'); ?></span>
        </label>
        <span class="error_hint">
            <span class="standard_hint"><?php echo app('translator')->get('mandatory field'); ?></span>
            <span class="individual_hint"><?php echo app('translator')->get('wrong email'); ?></span>
        </span>
    </div>
    <div class="field_block">
        <label>
            <input type="text" name="phone" autocomplete="off" maxlength="15" placeholder="+7 890 345 43 56"
                oninput="this.value=this.value.replace(/[^+0-9]/g,'');" data-validation="required" />
            <span class="field_name"><?php echo app('translator')->get('What is your telephone number?'); ?></span>
        </label>
        <span class="error_hint"><?php echo app('translator')->get('mandatory field'); ?></span>
    </div>
    <div class="field_block">
        <label>
            <input type="text" name="subject" autocomplete="off" maxlength="50" data-validation="required" />
            <span class="field_name"><?php echo app('translator')->get("What's the problem?"); ?></span>
        </label>
        <span class="error_hint"><?php echo app('translator')->get('mandatory field'); ?></span>
    </div>
    <div class="field_block">
        <label>
            <textarea name="message" autocomplete="off" data-validation="required" maxlength="500"></textarea>
            <span class="field_name"><?php echo app('translator')->get('Write your message here'); ?></span>
        </label>
        <span class="error_hint"><?php echo app('translator')->get('mandatory field'); ?></span>
    </div>
   
        <div class="btn_block">
            <div class="terms_agree">
                <label>
                    <input type="checkbox" data-validation="required" name="privacy_policy_accepted" value="1" />
                    <span class="check_btn"><?php echo app('translator')->get('I have read and accept'); ?>
                     <?php if(config('typicms.terms_url')): ?>
                        <a href="<?php echo e(config('typicms.terms_url')); ?>" target="_blank"><?php echo app('translator')->get('Terms of Service'); ?></a>
                        <?php if(config('typicms.privacy_url')): ?>
                            <?php echo app('translator')->get('and'); ?> <a href="<?php echo e(config('typicms.privacy_url')); ?>"
                                target="_blank"><?php echo app('translator')->get('Privacy Policy'); ?></a>
                        <?php endif; ?>
                         <?php endif; ?>
                    </span>
                </label>
                <span class="error_hint"><?php echo app('translator')->get('You must accept our terms of service and privacy policy'); ?></span>
            </div>
   
    <button class="primary_btn" aria-label="<?php echo app('translator')->get('Send'); ?>" id="submitBtn"
        type="submit"><?php echo app('translator')->get('Send'); ?></button>
</div>
<?php echo BootForm::close(); ?>

<?php echo GoogleReCaptchaV3::renderOne('contact_us_id','contact_us'); ?>

<?php $__env->startPush('js'); ?>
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
<?php $__env->stopPush(); ?><?php /**PATH C:\xampp\htdocs\ddenstom_laravel\resources\views/vendor/contacts/_fields-front.blade.php ENDPATH**/ ?>