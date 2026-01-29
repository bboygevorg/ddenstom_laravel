<?php

namespace TypiCMS\Modules\Services\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;
use TypiCMS\Modules\Core\Filters\FilterOr;
use TypiCMS\Modules\Services\Models\Service;
use TypiCMS\Modules\Core\Http\Controllers\BaseApiController;
use TypiCMS\Modules\Services\Models\ServiceSection;

class ServiceSectionsApiController extends BaseApiController
{
    public function index(Service $service, Request $request): LengthAwarePaginator
    {
        $data = QueryBuilder::for(ServiceSection::class)
            ->selectFields($request->input('fields.service_sections'))
            ->allowedSorts(['status_translated', 'position', 'title_translated'])
            ->allowedFilters([
                AllowedFilter::custom('title', new FilterOr()),
            ])
            ->allowedIncludes(['image'])
            ->where('service_id', $service->id)
            ->paginate($request->input('per_page'));
        return $data;
    }

    protected function updatePartial(Service $service, ServiceSection $section, Request $request)
    {
        foreach ($request->only('status', 'position') as $key => $content) {
            if ($section->isTranslatableAttribute($key)) {
                foreach ($content as $lang => $value) {
                    $section->setTranslation($key, $lang, $value);
                }
            } else {
                $section->{$key} = $content;
            }
        }

        $section->save();
    }

    public function destroy(Service $service, ServiceSection $section)
    {
        $section->delete();
    }
}
