<?php

namespace TypiCMS\Modules\Promotions\Composers;

use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;
use Maatwebsite\Sidebar\SidebarGroup;
use Maatwebsite\Sidebar\SidebarItem;

class SidebarViewComposer
{
    public function compose(View $view): void
    {
        if (Gate::denies('read promotions')) {
            return;
        }
        $view->sidebar->group(__('Content'), function (SidebarGroup $group) {
            $group->id = 'content';
            $group->weight = 30;
            $group->addItem(__('Promotions'), function (SidebarItem $item) {
                $item->id = 'promotions';
                $item->icon = config('typicms.modules.promotions.sidebar.icon');
                $item->weight = config('typicms.modules.promotions.sidebar.weight');
                $item->route('admin::index-promotions');
                $item->append('admin::create-promotion');
            });
        });
    }
}
