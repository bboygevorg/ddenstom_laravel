<?php

namespace TypiCMS\Modules\Services\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Laracasts\Presenter\PresentableTrait;
use Spatie\Translatable\HasTranslations;
use TypiCMS\Modules\Core\Models\Base;
use TypiCMS\Modules\Core\Models\File;
use TypiCMS\Modules\Core\Traits\HasFiles;
use TypiCMS\Modules\Core\Traits\Historable;
use TypiCMS\Modules\Services\Presenters\ModulePresenter;
use TypiCMS\Modules\Core\Models\Menulink;
use TypiCMS\Modules\Works\Models\Work;
use TypiCMS\Modules\Slides\Models\Slide;

class Service extends Base
{
    use HasFiles;
    use HasTranslations;
    use Historable;
    use PresentableTrait;

    protected string $presenter = ModulePresenter::class;

    protected $guarded = [];

    protected $appends = ['thumb'];
    public $sortable = [
        'order_column_name' => 'position',
    ];
    public array $translatable = [
        'title',
        'slug',
        'status',
        'summary',
        'body',
    ];

    protected function thumb(): Attribute
    {
        return new Attribute(
            get: fn () => $this->present()->image(null, 54),
        );
    }
    public function menulinks(): HasOne
    {
        return $this->hasOne(Menulink::class,'service_id');
    }

    public function allForSelect(): array
    {
        $items = $this->order()
            ->get()
            ->pluck('title', 'id')
            ->all();

        return ['' => ''] + $items;
    }

    public function image(): BelongsTo
    {
        return $this->belongsTo(File::class, 'image_id');
    }

    public function works(): BelongsToMany
    {
        return $this->belongsToMany(Work::class, 'services_works', 'service_id', 'work_id');
    }
    public function slides(): BelongsToMany
    {
        return $this->belongsToMany(Slide::class, 'services_slides', 'service_id', 'slide_id');
    }
    
    public function sections(): HasMany
    {
        return $this->hasMany(ServiceSection::class)->order();
    }

    public function publishedSections(): HasMany
    {
        return $this->sections()->published();
    }
}
