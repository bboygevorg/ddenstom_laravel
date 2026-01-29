<div class="contacts_section">
    <div class="page_container">
        <h2 class="section_title"><?php echo e($section->title); ?></h2>
        <div class="section_subtitle"><?php echo nl2br($section->sub_title); ?></div>
        <div class="page_row">
            <div class="contacts_col">
                <ul class="contacts_list">
                    <?php if(config('typicms.' . config('app.locale') . '.working_time')): ?>
                        <li> <span
                                class="info_block icon_clock"><?php echo e(config('typicms.' . config('app.locale') . '.working_time')); ?></span>
                        </li>
                    <?php endif; ?>
                    <?php if(config('typicms.phone_number')): ?>
                        <li><a href="tel:<?php echo e(config('typicms.phone_number')); ?>"
                                class="info_block icon_phone"><?php echo e(config('typicms.phone_number')); ?></a></li>
                    <?php endif; ?>
                    <?php if(config('typicms.whatsapp_phone_number')): ?>
                        <li> <a href="https://wa.me/<?php echo e(config('typicms.whatsapp_phone_number')); ?>"
                                class="info_block icon_whatsapp"
                                target="_blank"><?php echo e(config('typicms.whatsapp_phone_number')); ?></a></li>
                    <?php endif; ?>
                    <?php if(config('typicms.' . config('app.locale') . '.address')): ?>
                        <li>
                            <span
                                class="info_block icon_pin"><?php echo e(config('typicms.' . config('app.locale') . '.address')); ?></span>
                        </li>
                    <?php endif; ?>
                    <?php if(config('typicms.store_email')): ?>
                        <li><a href="mailto:<?php echo e(config('typicms.store_email')); ?>"
                                class="info_block icon_email"><?php echo e(config('typicms.store_email')); ?></a></li>
                    <?php endif; ?>
                </ul>
                <?php echo view('menus::public._menu', ['name' => 'social']) ?>
            </div>
                <div class="map_block" style="position:relative;overflow:hidden;">
                    <a href="https://yandex.com/maps?utm_medium=mapframe&utm_source=maps"
                        style="color:#eee;font-size:12px;position:absolute;top:0px;">Yandex Maps</a>
                    <a href="https://yandex.com/maps/-/CDuqjIp~"
                        style="color:#eee;font-size:12px;position:absolute;top:14px;">Yandex Maps: search for places,
                        transport, and routes</a>
                    <iframe src="https://api-maps.yandex.com/frame/v1/-/CDuqjIp~" width="100%" height="500"
                        frameborder="1" allowfullscreen="true" style="position:relative;"></iframe>
                </div>
        </div>
    </div>
</div>
<?php /**PATH C:\xampp\htdocs\ddenstom_laravel\resources\views/vendor/pages/public/_section-map.blade.php ENDPATH**/ ?>