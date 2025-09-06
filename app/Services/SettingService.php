<?php

namespace App\Services;

use App\Models\Setting;

class SettingService
{
    public function createOrUpdateSettings(array $data)
    {
        $settings = Setting::firstOrNew();
        $settings->fill($data);
        // Handle logo upload
        if (isset($data['logo']) && $data['logo']) {
            $logoPath = $data['logo']->store('images', 'public');
            $settings->logo = $logoPath;
        }

        // Handle image upload
        if (isset($data['image']) && $data['image']) {
            $imagePath = $data['image']->store('images', 'public');
            $settings->image = $imagePath;
        }

        // Handle top image upload
        if (isset($data['focus_image']) && $data['focus_image']) {
            $topImagePath = $data['focus_image']->store('images', 'public');
            $settings->focus_image = $topImagePath;
        }
        $settings->save();
    }
    /**
     * Get Setting
     *
     * @return mixed
     */
    public function getSetting(): mixed
    {
        return Setting::first();
    }
}
