<?php

namespace TypiCMS\Modules\Doctors\Composers;

use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;
use Maatwebsite\Sidebar\SidebarGroup;
use Maatwebsite\Sidebar\SidebarItem;

class SidebarViewComposer
{
    public function compose(View $view): void
    {
        if (Gate::denies('read doctors')) {
            return;
        }
        $view->sidebar->group(__('Content'), function (SidebarGroup $group) {
            $group->id = 'content';
            $group->weight = 30;
            $group->addItem(__('Doctors'), function (SidebarItem $item) {
                $item->id = 'doctors';
                $item->icon = config('typicms.modules.doctors.sidebar.icon');
                $item->weight = config('typicms.modules.doctors.sidebar.weight');
                $item->route('admin::index-doctors');
                $item->append('admin::create-doctor');
            });
        });
    }
}
