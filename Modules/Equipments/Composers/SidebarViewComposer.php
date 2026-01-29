<?php

namespace TypiCMS\Modules\Equipments\Composers;

use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;
use Maatwebsite\Sidebar\SidebarGroup;
use Maatwebsite\Sidebar\SidebarItem;

class SidebarViewComposer
{
    public function compose(View $view): void
    {
        if (Gate::denies('read equipments')) {
            return;
        }
        $view->sidebar->group(__('Content'), function (SidebarGroup $group) {
            $group->id = 'content';
            $group->weight = 30;
            $group->addItem(__('Equipments'), function (SidebarItem $item) {
                $item->id = 'equipments';
                $item->icon = config('typicms.modules.equipments.sidebar.icon');
                $item->weight = config('typicms.modules.equipments.sidebar.weight');
                $item->route('admin::index-equipments');
                $item->append('admin::create-equipment');
            });
        });
    }
}
