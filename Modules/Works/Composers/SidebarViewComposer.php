<?php

namespace TypiCMS\Modules\Works\Composers;

use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;
use Maatwebsite\Sidebar\SidebarGroup;
use Maatwebsite\Sidebar\SidebarItem;

class SidebarViewComposer
{
    public function compose(View $view): void
    {
        if (Gate::denies('read works')) {
            return;
        }
        $view->sidebar->group(__('Content'), function (SidebarGroup $group) {
            $group->id = 'content';
            $group->weight = 30;
            $group->addItem(__('Works'), function (SidebarItem $item) {
                $item->id = 'works';
                $item->icon = config('typicms.modules.works.sidebar.icon');
                $item->weight = config('typicms.modules.works.sidebar.weight');
                $item->route('admin::index-works');
                $item->append('admin::create-work');
            });
        });
    }
}
