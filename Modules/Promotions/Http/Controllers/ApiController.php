<?php

namespace TypiCMS\Modules\Promotions\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;
use TypiCMS\Modules\Core\Filters\FilterOr;
use TypiCMS\Modules\Core\Http\Controllers\BaseApiController;
use TypiCMS\Modules\Promotions\Models\Promotion;

class ApiController extends BaseApiController
{
    public function index(Request $request): LengthAwarePaginator
    {
        $data = QueryBuilder::for(Promotion::class)
            ->selectFields($request->input('fields.promotions'))
            ->allowedSorts(['status_translated','position', 'title_translated'])
            ->allowedFilters([
                AllowedFilter::custom('title', new FilterOr()),
            ])
            ->allowedIncludes(['image'])
            ->paginate($request->input('per_page'));

        return $data;
    }

    protected function updatePartial(Promotion $promotion, Request $request)
    {
        foreach ($request->only('status','position') as $key => $content) {
            if ($promotion->isTranslatableAttribute($key)) {
                foreach ($content as $lang => $value) {
                    $promotion->setTranslation($key, $lang, $value);
                }
            } else {
                $promotion->{$key} = $content;
            }
        }

        $promotion->save();
    }

    public function destroy(Promotion $promotion)
    {
        $promotion->delete();
    }
}
