<?php

namespace TypiCMS\Modules\Blogs\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;
use TypiCMS\Modules\Core\Filters\FilterOr;
use TypiCMS\Modules\Core\Http\Controllers\BaseApiController;
use TypiCMS\Modules\Blogs\Models\Blog;

class ApiController extends BaseApiController
{
    public function index(Request $request): LengthAwarePaginator
    {
        $data = QueryBuilder::for(Blog::class)
            ->selectFields($request->input('fields.blogs'))
            ->allowedSorts(['status_translated', 'title_translated'])
            ->allowedFilters([
                AllowedFilter::custom('title', new FilterOr()),
            ])
            ->allowedIncludes(['image'])
            ->paginate($request->input('per_page'));

        return $data;
    }

    protected function updatePartial(Blog $blog, Request $request)
    {
        foreach ($request->only('status') as $key => $content) {
            if ($blog->isTranslatableAttribute($key)) {
                foreach ($content as $lang => $value) {
                    $blog->setTranslation($key, $lang, $value);
                }
            } else {
                $blog->{$key} = $content;
            }
        }

        $blog->save();
    }

    public function destroy(Blog $blog)
    {
        $blog->delete();
    }
}
