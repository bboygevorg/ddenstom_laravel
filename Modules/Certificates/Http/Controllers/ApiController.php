<?php

namespace TypiCMS\Modules\Certificates\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;
use TypiCMS\Modules\Core\Filters\FilterOr;
use TypiCMS\Modules\Core\Http\Controllers\BaseApiController;
use TypiCMS\Modules\Certificates\Models\Certificate;
use TypiCMS\Modules\Doctors\Models\Doctor;

class ApiController extends BaseApiController
{
    public function index(Doctor $doctor,Request $request): LengthAwarePaginator
    {
        $data = QueryBuilder::for(Certificate::class)
            ->selectFields($request->input('fields.certificates'))
            ->allowedSorts(['status_translated','position', 'title_translated'])
            ->allowedFilters([
                AllowedFilter::custom('title', new FilterOr()),
            ])
            ->allowedIncludes(['image'])
            ->where('doctor_id', $doctor->id)
            ->paginate($request->input('per_page'));

        return $data;
    }

    protected function updatePartial(Doctor $doctor,Certificate $certificate, Request $request)
    {
        foreach ($request->only('status','position') as $key => $content) {
            if ($certificate->isTranslatableAttribute($key)) {
                foreach ($content as $lang => $value) {
                    $certificate->setTranslation($key, $lang, $value);
                }
            } else {
                $certificate->{$key} = $content;
            }
        }

        $certificate->save();
    }

    public function destroy(Doctor $doctor,Certificate $certificate)
    {
        $certificate->delete();
    }
}
