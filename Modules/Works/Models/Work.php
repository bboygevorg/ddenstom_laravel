<?php

namespace TypiCMS\Modules\Works\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Laracasts\Presenter\PresentableTrait;
use Spatie\Translatable\HasTranslations;
use TypiCMS\Modules\Core\Models\Base;
use TypiCMS\Modules\Core\Models\File;
use TypiCMS\Modules\Core\Traits\HasFiles;
use TypiCMS\Modules\Core\Traits\Historable;
use TypiCMS\Modules\Works\Presenters\ModulePresenter;

class Work extends Base
{
    use HasFiles;
    use HasTranslations;
    use Historable;
    use PresentableTrait;

    protected string $presenter = ModulePresenter::class;

    protected $guarded = [];

    protected $appends = ['thumb'];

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

    public function image(): BelongsTo
    {
        return $this->belongsTo(File::class, 'image_id');
    }
    public function sections(): BelongsToMany
    {
        return $this->belongsToMany(PageSections::class, 'section_works');
    }
    public function services(): BelongsToMany
    {
        return $this->belongsToMany(Services::class, 'services_works');
    }
    public function allForSelect($ids = null)
    {
        return $this->setJsonFromData($this->order()->get()->all(), $ids);
    }

    public function getSelectedWorks($ids)
    {
        $works = self::whereIn('id', $ids->pluck('id')->all())->get();
        return $this->setJsonFromData($works);
    }
    private function setJsonFromData($data, $ids = [])
    {
        $worksSelect = [];
        $keys = [];
        $selected = [];
        if ($data) {
            foreach ($data as $val) {
                $worksSelect[] = ['id' => $val->id, 'src' => $val->present()->image(), 'alt' => $val->title];
            }
        }

        if (!empty($ids)) {
            foreach ($ids as $id) {
                if ($key = array_search($id->id, array_column($worksSelect, 'id'))) {
                    $selected[] = $worksSelect[$key];
                    $keys[] = $key;
                }
            }
            $unset = array_diff_key($worksSelect, array_flip($keys));
            $worksSelect = array_merge($selected, $unset);
        }
        return json_encode($worksSelect);
    }


}
