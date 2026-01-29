<?php

namespace App\Breadcrumbs;

class Breadcrumb
{
    public static function render($page, $model = null,$models=null,$relation=null)
    {
        $breadcrumbs = [];

        $breadcrumbs[] = (object)['title' => __('Home'), 'url' => '/'];

        if ($page && method_exists($page, 'uri')) {
            $uri = $page->uri();

            if (!empty($uri)) {
                $breadcrumbs[] = (object)['title' => $page->title, 'url' => $uri];
            }
        }
        if ($model->service) {
            $breadcrumbs[] = (object)['title' => $model->service->title, 'url' => $model->service->uri()];
        }
        
        if ($model) {
            $breadcrumbs[] = (object)['title' => $model->title, 'url' => $model->uri()];
        }

        return $breadcrumbs;
    }
}
