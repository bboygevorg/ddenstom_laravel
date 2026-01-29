<?php

namespace TypiCMS\Modules\Core\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;
use stdClass;
use TypiCMS\Modules\Core\Models\Setting;
use TypiCMS\Modules\Core\Services\FileUploader;
use Illuminate\Support\Facades\Validator;
use Bkwld\Croppa\Facades\Croppa;
use Exception;
use Illuminate\Support\Facades\Log;

class SettingsAdminController extends BaseAdminController
{
    public function index(): View
    {
        $data = new stdClass();
        foreach (Setting::get() as $model) {
            $value = is_numeric($model->value) ? (int) $model->value : $model->value;
            $group_name = $model->group_name;
            $key_name = $model->key_name;
            if ($group_name != 'config') {
                if (!isset($data->{$group_name})) {
                    $data->{$group_name} = new stdClass();
                }
                $data->{$group_name}->{$key_name} = $value;
            } else {
                $data->{$key_name} = $value;
            }
        }

        return view('settings::admin.index')
            ->with(compact('data'));
    }

    public function save(Request $request, FileUploader $fileUploader): RedirectResponse
    {
        $data = $request->except('_token', 'image','footer_logo');


        if ($request->hasFile('image')) {
            $validator = Validator::make($request->all(), [
                'image' => 'image',
            ]);
            if ($validator->passes()) {
                $file = $fileUploader->handle($request->file('image'), 'settings');
                $this->deleteKeyImage('image');
                $data['image'] = $file['filename'];
            }
        }

        if ($request->hasFile('footer_logo')) {
            $validator = Validator::make($request->all(), [
                'footer_logo' => 'image',
            ]);
            if ($validator->passes()) {
                $file = $fileUploader->handle($request->file('footer_logo'), 'settings');
                $this->deleteKeyImage('footer_logo');
                $data['footer_logo'] = $file['filename'];
            }
        }



        foreach ($data as $group_name => $array) {
            if (!is_array($array)) {
                $array = [$group_name => $array];
                $group_name = 'config';
            }
            foreach ($array as $key_name => $value) {
                $model = Setting::firstOrCreate(['key_name' => $key_name, 'group_name' => $group_name]);
                $model->value = $value;
                $model->save();
            }
        }

        return redirect()->route('admin::index-settings');
    }

    public function deleteImage(Request $request): void
    {
        $key = array_keys($request->all());
        if($key){
            $this->deleteKeyImage($key[0]);
        }
    }


    private function deleteKeyImage($key){
        if ($filename = Setting::where('key_name', $key)->value('value')) {
            try {
                Croppa::delete('storage/settings/'.$filename);
            } catch (Exception $e) {
                Log::info($e->getMessage());
            }
        }
        Setting::where('key_name', $key)->delete();
    }
    public function clearCache(): RedirectResponse
    {
        Cache::flush();
        $message = __('Cache cleared.');

        return redirect()->route('admin::index-settings')
            ->with(compact('message'));
    }
}
