<li>
    <picture>
        <source media="(min-width:2561px)" width="452" height="377" srcset="{{ $image->present()->image(452,null, ['quality' => config('croppa.quality')]) }} 1x, {{ $image->present()->image(452*2,null, ['quality' => config('croppa.quality')]) }} 2x">
        <source media="(min-width:1921px)" width="381" height="312" srcset="{{ $image->present()->image(452,null, ['quality' => config('croppa.quality')]) }} 1x, {{ $image->present()->image(452*2,null, ['quality' => config('croppa.quality')]) }} 2x">
        <source media="(min-width:1441px)" width="283" height="236" srcset="{{ $image->present()->image(452,null, ['quality' => config('croppa.quality')]) }} 1x, {{ $image->present()->image(452*2,null, ['quality' => config('croppa.quality')]) }} 2x">
        <img src="{{ $image->present()->image(209,null, ['quality' => config('croppa.quality')]) }}" width="209" height="184" alt="{{ $image->alt_attribute }}" title="{{ $model->title }}"/>
    </picture>
</li>