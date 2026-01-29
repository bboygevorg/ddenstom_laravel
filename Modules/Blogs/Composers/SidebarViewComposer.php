<?php

namespace TypiCMS\Modules\Blogs\Composers;

use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;
use Maatwebsite\Sidebar\SidebarGroup;
use Maatwebsite\Sidebar\SidebarItem;

class SidebarViewComposer
{
    public function compose(View $view): void
    {
        if (Gate::denies('read blogs')) {
            return;
        }
        $view->sidebar->group(__('Content'), function (SidebarGroup $group) {
            $group->id = 'content';
            $group->weight = 30;
            $group->addItem(__('Blogs'), function (SidebarItem $item) {
                $item->id = 'blogs';
                $item->icon = config('typicms.modules.blogs.sidebar.icon');
                $item->weight = config('typicms.modules.blogs.sidebar.weight');
                $item->route('admin::index-blogs');
                $item->append('admin::create-blog');
            });
        });
    }
}
