<?php

namespace TypiCMS\Modules\Services\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use Laracasts\Presenter\PresentableTrait;
use Spatie\EloquentSortable\Sortable;
use Spatie\EloquentSortable\SortableTrait;
use Spatie\Translatable\HasTranslations;
use TypiCMS\Modules\Services\Presenters\ModulePresenter;
use TypiCMS\Modules\Core\Traits\HasFiles;
use TypiCMS\Modules\Core\Models\File;
use TypiCMS\Modules\Core\Traits\Historable;
use TypiCMS\Modules\Doctors\Models\Doctor;
use TypiCMS\Modules\Core\Models\Base;
use TypiCMS\Modules\Core\Models\Menulink;

class ServiceSection extends Base implements Sortable
{
    use HasFiles;
    use HasTranslations;
    use Historable;
    use PresentableTrait;
    use SortableTrait;

    protected string $presenter = ModulePresenter::class;

    protected $guarded = [];

    protected $appends = ['thumb'];

    public array $translatable = [
        'title',
        'slug',
        'status',
        'body',
        'sub_title',
        'summary',
        'gallery_title',
        'gallery_sub_title',
        'doctor_block_title',
        'doctor_block_sub_title',
        'price_block_title',
        'price_block_sub_title',
        'amount',
    ];

    public $sortable = [
        'order_column_name' => 'position',
    ];

    public function buildSortQuery()
    {
        return static::query()->where('service_id', $this->service_id);
    }

    protected function thumb(): Attribute
    {
        return new Attribute(
            get: fn () => $this->present()->image(null, 54),
        );
    }

    public function uri($locale = null): string
    {
        $locale = $locale ?: config('app.locale');
        $route = $locale . '::' . Str::singular('service-section');
        if (Route::has($route)) {
            return route($route, [$this->service->translate('slug', $locale), $this->translate('slug', $locale)]);
        }

        return $route;
    }

    public function editUrl(): string
    {
        $route = 'admin::edit-service_section';
        if (Route::has($route)) {
            return route($route, [$this->service_id, $this->id]);
        }

        return route('admin::dashboard');
    }

    public function indexUrl(): string
    {
        $route = 'admin::edit-service';
        if (Route::has($route)) {
            return route($route, $this->service_id);
        }

        return route('admin::dashboard');
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function menulinks(): BelongsTo
    {
        return $this->belongsTo(Menulink::class);
    }

    public function image(): BelongsTo
    {
        return $this->belongsTo(File::class, 'image_id');
    }

    public function doctors(): BelongsToMany
    {
        return $this->belongsToMany(Doctor::class, 'service_sections_doctors', 'services_section_id', 'doctor_id');
    }

}
