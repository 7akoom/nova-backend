<?php

namespace App\Services;

use App\Models\Service;
use App\Models\ServiceFeature;
use Illuminate\Support\Facades\Log;

class ServiceService
{
    public function store(array $data): Service
    {
        try {
            if (!empty($data['icon']) && method_exists($data['icon'], 'getClientOriginalName')) {
                $iconName = time() . '_' . $data['icon']->getClientOriginalName();
                $data['icon']->move(public_path('uploads/services'), $iconName);
                $data['icon'] = 'uploads/services/' . $iconName;
            } else {
                $data['icon'] = null;
            }

            $service = Service::create([
                'ar_name'  => $data['ar_name'],
                'en_name'  => $data['en_name'],
                'ar_title' => $data['ar_title'],
                'en_title' => $data['en_title'],
                'icon'     => $data['icon'],
            ]);

            $ar_features = $data['ar_feature'] ?? [];
            $en_features = $data['en_feature'] ?? [];

            foreach ($ar_features as $index => $ar_feature) {
                if (!$ar_feature && empty($en_features[$index])) continue;

                ServiceFeature::create([
                    'service_id' => $service->id,
                    'ar_feature' => $ar_feature,
                    'en_feature' => $en_features[$index] ?? '',
                ]);
            }

            return $service;
        } catch (\Exception $e) {
            Log::error('Service Store Error: ' . $e->getMessage());
            throw $e;
        }
    }

    public function update(Service $service, array $data): Service
    {
        if (!empty($data['icon']) && method_exists($data['icon'], 'getClientOriginalName')) {
            $iconName = time() . '_' . $data['icon']->getClientOriginalName();
            $data['icon']->move(public_path('uploads/services'), $iconName);
            $data['icon'] = 'uploads/services/' . $iconName;
            if ($service->icon && file_exists(public_path($service->icon))) {
                @unlink(public_path($service->icon));
            }
        } else {
            $data['icon'] = $service->icon;
        }

        $service->update([
            'ar_name'  => $data['ar_name'],
            'en_name'  => $data['en_name'],
            'ar_title' => $data['ar_title'],
            'en_title' => $data['en_title'],
            'icon'     => $data['icon'],
        ]);

        $service->features()->delete();

        $submittedAr = $data['ar_feature'] ?? [];
        $submittedEn = $data['en_feature'] ?? [];

        foreach ($submittedAr as $index => $arFeature) {
            $enFeature = $submittedEn[$index] ?? '';

            if (!empty($arFeature) || !empty($enFeature)) {
                $service->features()->create([
                    'ar_feature' => $arFeature,
                    'en_feature' => $enFeature,
                ]);
            }
        }

        return $service;
    }

    public function delete(Service $service)
    {
        if ($service->icon && file_exists(public_path($service->icon))) {
            @unlink(public_path($service->icon));
        }

        return $service->delete();
    }
}
