<?php if(Route::has($lang . '::search')): ?>
<div class="search_block">
    <form class="search_form" method="get" action="<?php echo e(route($lang . '::search')); ?>">
        <label class="search_field">
            <input type="text" name="search" id="autocompleteInput" maxlength="200" placeholder="<?php echo app('translator')->get('Search'); ?>"
                aria-label="<?php echo app('translator')->get('Search'); ?>" autocomplete="off" />
            <div class="search_autocomplete">
                <ul id="autocompleteResultsList"></ul>
            </div>
        </label>
        <button class="search_btn icon_search" type="submit" aria-label="<?php echo app('translator')->get('Search'); ?>"></button>
    </form>
</div>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\ddenstom_laravel\resources\views/vendor/search/public/_form.blade.php ENDPATH**/ ?>