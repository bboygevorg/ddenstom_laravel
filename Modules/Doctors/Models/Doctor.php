<?php

namespace TypiCMS\Modules\Doctors\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Laracasts\Presenter\PresentableTrait;
use Spatie\Translatable\HasTranslations;
use TypiCMS\Modules\Core\Models\Base;
use TypiCMS\Modules\Core\Models\File;
use TypiCMS\Modules\Certificates\Models\Certificate;
use TypiCMS\Modules\Core\Traits\HasFiles;
use TypiCMS\Modules\Core\Traits\Historable;
use TypiCMS\Modules\Doctors\Presenters\ModulePresenter;

class Doctor extends Base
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
        'sub_title',
        'summary',
        'body',
        'work_position',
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

    public function image(): BelongsTo
    {
        return $this->belongsTo(File::class, 'image_id');
    }

    public function allForSelect($ids = null)
    {
        return $this->setJsonFromData($this->order()->get()->all(), $ids);
    }

    public function certificates(): HasMany
    {
        return $this->hasMany(Certificate::class)->order();
    }
    
    public function getSelectedDoctors($ids)
    {
        $doctors = self::whereIn('id', $ids->pluck('id')->all())->get();
        return $this->setJsonFromData($doctors);
    }
    private function setJsonFromData($data, $ids = [])
    {
        $doctorsSelect = [];
        $keys = [];
        $selected = [];
        if ($data) {
            foreach ($data as $val) {
                $doctorsSelect[] = ['id' => $val->id, 'src' => $val->present()->image(), 'alt' => $val->title];
            }
        }

        if (!empty($ids)) {
            foreach ($ids as $id) {
                if ($key = array_search($id->id, array_column($doctorsSelect, 'id'))) {
                    $selected[] = $doctorsSelect[$key];
                    $keys[] = $key;
                }
            }
            $unset = array_diff_key($doctorsSelect, array_flip($keys));
            $doctorsSelect = array_merge($selected, $unset);
        }
        return json_encode($doctorsSelect);
    }
}
