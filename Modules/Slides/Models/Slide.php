<?php

namespace TypiCMS\Modules\Slides\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Laracasts\Presenter\PresentableTrait;
use Spatie\EloquentSortable\Sortable;
use Spatie\EloquentSortable\SortableTrait;
use Spatie\Translatable\HasTranslations;
use TypiCMS\Modules\Core\Models\Base;
use TypiCMS\Modules\Core\Models\File;
use TypiCMS\Modules\Core\Models\Page;
use TypiCMS\Modules\Core\Models\PageSection;
use TypiCMS\Modules\Core\Traits\Historable;
use TypiCMS\Modules\Slides\Presenters\ModulePresenter;

class Slide extends Base implements Sortable
{
    use HasTranslations;
    use Historable;
    use PresentableTrait;
    use SortableTrait;

    protected string $presenter = ModulePresenter::class;

    protected $guarded = [];

    protected $appends = ['thumb'];

    public array $translatable = [
        'status',
        'body',
        'title',
        'sticker_tag',
        'url',
        'sticker_title',
    ];

    public $sortable = [
        'order_column_name' => 'position',
    ];

    protected function thumb(): Attribute
    {
        return new Attribute(
            get: fn () => $this->present()->image(null, 54),
        );
    }

    public function page(): BelongsTo
    {
        return $this->belongsTo(Page::class);
    }

    public function image(): BelongsTo
    {
        return $this->belongsTo(File::class, 'image_id');
    }
    public function sections(): BelongsToMany
    {
        return $this->belongsToMany(PageSections::class, 'section_slides');
    }
    public function services(): BelongsToMany
    {
        return $this->belongsToMany(Services::class, 'services_slides');
    }
    public function allForSelect($ids = null)
    {
        return $this->setJsonFromData($this->order()->get()->all(), $ids);
    }

    public function getSelectedSlides($ids)
    {
        $slides = self::whereIn('id', $ids->pluck('id')->all())->get();
        return $this->setJsonFromData($slides);
    }
    private function setJsonFromData($data, $ids = [])
    {
        $slidesSelect = [];
        $keys = [];
        $selected = [];
        if ($data) {
            foreach ($data as $val) {
                $slidesSelect[] = ['id' => $val->id, 'src' => $val->present()->image(), 'alt' => $val->title];
            }
        }

        if (!empty($ids)) {
            foreach ($ids as $id) {
                if ($key = array_search($id->id, array_column($slidesSelect, 'id'))) {
                    $selected[] = $slidesSelect[$key];
                    $keys[] = $key;
                }
            }
            $unset = array_diff_key($slidesSelect, array_flip($keys));
            $slidesSelect = array_merge($selected, $unset);
        }
        return json_encode($slidesSelect);
    }
}
