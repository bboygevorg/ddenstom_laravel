<?php

namespace TypiCMS\Modules\Works\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;
use TypiCMS\Modules\Core\Filters\FilterOr;
use TypiCMS\Modules\Core\Http\Controllers\BaseApiController;
use TypiCMS\Modules\Works\Models\Work;

class ApiController extends BaseApiController
{
    public function index(Request $request): LengthAwarePaginator
    {
        $data = QueryBuilder::for(Work::class)
            ->selectFields($request->input('fields.works'))
            ->allowedSorts(['status_translated', 'title_translated'])
            ->allowedFilters([
                AllowedFilter::custom('title', new FilterOr()),
            ])
            ->allowedIncludes(['image'])
            ->paginate($request->input('per_page'));

        return $data;
    }

    protected function updatePartial(Work $work, Request $request)
    {
        foreach ($request->only('status') as $key => $content) {
            if ($work->isTranslatableAttribute($key)) {
                foreach ($content as $lang => $value) {
                    $work->setTranslation($key, $lang, $value);
                }
            } else {
                $work->{$key} = $content;
            }
        }

        $work->save();
    }

    public function destroy(Work $work)
    {
        $work->delete();
    }
}
