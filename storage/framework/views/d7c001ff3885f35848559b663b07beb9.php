<div class="page_loader">
    <img src="<?php echo e(asset('css/images/loader.svg')); ?>" alt="" title="" width="129" height="80" />
</div>
<span class="page_bg">
    <span class="top_right" style="background-image: url(<?php echo e(asset('css/images/decor/top_right.svg')); ?>)"></span>
    <span class="middle_right" style="background-image: url(<?php echo e(asset('css/images/decor/middle_right.svg')); ?>)"></span>
    <span class="bottom_right" style="background-image: url(<?php echo e(asset('css/images/decor/bottom_right.svg')); ?>)"></span>
    <span class="top_left" style="background-image: url(<?php echo e(asset('css/images/decor/top_left.svg')); ?>)"></span>
    <span class="middle_left" style="background-image: url(<?php echo e(asset('css/images/decor/middle_left.svg')); ?>)"></span>
    <span class="bottom_left" style="background-image: url(<?php echo e(asset('css/images/decor/bottom_left.svg')); ?>)"></span>
</span>
<div class="header">
    <div class="header_top">
        <div class="page_container">
            <div class="hot_info">
                <?php if(config('typicms.' . config('app.locale') . '.working_time')): ?>
                    <span
                        class="info_block icon_clock"><?php echo e(config('typicms.' . config('app.locale') . '.working_time')); ?></span>
                <?php endif; ?>
                <?php if(config('typicms.' . config('app.locale') . '.address')): ?>
                <?php if(TypiCMS::getPageLinkedToModule('contacts')): ?>
                <a href="<?php echo e(url(TypiCMS::getPageLinkedToModule('contacts')->uri())); ?>"
                class="info_block icon_pin"><?php echo e(config('typicms.' . config('app.locale') . '.address')); ?></a>
                <?php else: ?>
                <a href="#"
                class="info_block icon_pin"><?php echo e(config('typicms.' . config('app.locale') . '.address')); ?></a>
                <?php endif; ?>
                   
                <?php endif; ?>
                <?php if(config('typicms.phone_number')): ?>
                    <a href="tel:<?php echo e(config('typicms.phone_number')); ?>"
                        class="info_block icon_phone"><?php echo e(config('typicms.phone_number')); ?></a>
                <?php endif; ?>
                <?php if(config('typicms.whatsapp_phone_number')): ?>
                    <a href="https://wa.me/<?php echo e(config('typicms.whatsapp_phone_number')); ?>"
                        class="info_block icon_whatsapp"
                        target="_blank"><?php echo e(config('typicms.whatsapp_phone_number')); ?></a>
                <?php endif; ?>


            </div>
            <?php echo $__env->make('search::public._form', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            <button class="sign_btn contact_btn" aria-label="<?php echo app('translator')->get('Make an appointment'); ?>"><?php echo app('translator')->get('Make an appointment'); ?></button>
        </div>
    </div>
    <div class="header_bottom">
        <div class="page_container">
            <div class="main_logo">
                <?php if(isset($page) && $page['is_home'] != '1'): ?>
                    <a href="<?php echo e(TypiCMS::homeUrl()); ?>"><?php echo e(TypiCMS::title()); ?>

                <?php endif; ?>
                <picture>
                    <source media="(min-width: 1025px)"
                        srcset="<?php echo e(Storage::url('settings/' . config('typicms.image'))); ?>" width="159"
                        height="66" />
                    <img src="<?php echo e(Storage::url('settings/' . config('typicms.footer_logo'))); ?>"
                        alt="<?php echo e(TypiCMS::title()); ?>" title="<?php echo e(TypiCMS::title()); ?>" width="64" height="28" />
                </picture>
                <?php if(isset($page) && $page['is_home'] != '1'): ?>
                    </a>
                <?php endif; ?>
            </div>
            <div class="menu_block">
                <div class="menu_inner">
                    <?php echo view('menus::public._menu', ['name' => 'header']) ?>
                </div>
            </div>
            <button class="menu_btn" aria-label="mobile menu">
                <span></span>
            </button>
        </div>
    </div>
</div>

<?php $__env->startPush('js'); ?>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var autocompleteInput = document.getElementById('autocompleteInput');
            var resultsList = document.getElementById('autocompleteResultsList');
            var path = "<?php echo e(route($lang . '::search-autocomplete')); ?>";
            autocompleteInput.addEventListener('input', async function() {
                var searchTerm = autocompleteInput.value;
                resultsList.innerHTML = '';
                if (searchTerm.length > 2) {
                    try {
                        var response = await fetch(`${path}?term=${searchTerm}`, {
                            headers: {
                                'X-Fetch-Request': 'true',
                            },
                        });
                        var jsonResponse = await response.json();
                        var resultsArray = JSON.parse(jsonResponse);
                        if (resultsArray.results) {
                            resultsList.innerHTML = '';
                            resultsArray.results.forEach(function(result) {
                                var li = document.createElement('li');
                                var a = document.createElement('a');
                                a.href = result.uri;
                                a.textContent = result.title;
                                li.appendChild(a);
                                resultsList.appendChild(li);
                            });
                        }

                    } catch (error) {
                        console.error(error);
                    }
                }
            });
        });
    </script>
<?php $__env->stopPush(); ?>
<?php /**PATH C:\xampp\htdocs\ddenstom_laravel\resources\views/vendor/core/public/_site_header.blade.php ENDPATH**/ ?>