<?php

namespace App\Http\Controllers\Dashboard;

use App\Models\Setting;
use App\Services\SettingService;
use App\Http\Controllers\Controller;
use App\Http\Requests\Setting\UpdateSettingRequest;

class SettingController extends Controller
{
    protected $settingService;

    public function __construct(SettingService $settingService)
    {
        $this->settingService = $settingService;
    }

    public function index()
    {
        $setting = Setting::first();
        return view('setting.index', compact('setting'));
    }

    public function edit(Setting $setting)
    {
        return view('setting.edit', compact('setting'));
    }

    public function update(UpdateSettingRequest $request, Setting $setting)
    {
        $this->settingService->updateSetting($setting, $request->validated());

        return redirect('/')
            ->with('success', 'تم تحديث إعدادات الموقع بنجاح.');
    }
}
