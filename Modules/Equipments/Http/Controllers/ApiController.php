<?php

namespace TypiCMS\Modules\Equipments\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;
use TypiCMS\Modules\Core\Filters\FilterOr;
use TypiCMS\Modules\Core\Http\Controllers\BaseApiController;
use TypiCMS\Modules\Equipments\Models\Equipment;

class ApiController extends BaseApiController
{
    public function index(Request $request): LengthAwarePaginator
    {
        $data = QueryBuilder::for(Equipment::class)
            ->selectFields($request->input('fields.equipments'))
            ->allowedSorts(['status_translated', 'title_translated'])
            ->allowedFilters([
                AllowedFilter::custom('title', new FilterOr()),
            ])
            ->allowedIncludes(['image'])
            ->paginate($request->input('per_page'));

        return $data;
    }

    protected function updatePartial(Equipment $equipment, Request $request)
    {
        foreach ($request->only('status') as $key => $content) {
            if ($equipment->isTranslatableAttribute($key)) {
                foreach ($content as $lang => $value) {
                    $equipment->setTranslation($key, $lang, $value);
                }
            } else {
                $equipment->{$key} = $content;
            }
        }

        $equipment->save();
    }

    public function destroy(Equipment $equipment)
    {
        $equipment->delete();
    }
}
