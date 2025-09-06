<?php

namespace App\Services;

use App\Models\Slider;
use Exception;
use Illuminate\Database\Eloquent\Collection;

class SliderService
{
    /**
     * Store Slider
     *
     * @param array $data
     * @return mixed
     * @throws Exception
     */
    public function storeSlider(array $data): mixed
    {
        //Add Slider
        $slider = Slider::create($data);

        if (isset($data['image'])) {
            $slider->media()->create([
                'mediaable_id' => $slider->id,
                // Set the mediaable_id
                'mediaable_type' => Slider::class,
                'file_path' => $data['image']->store('images', 'public')
            ]);
        }

        return $slider;
    }

    /**
     * Update Slider
     *
     * @param $slider
     * @param array $data
     * @return mixed|void
     */
    public function updateSlider($slider, array $data)
    {
        $slider->update($data);
        if (isset($data['image']) && $data['image']) {
            $media = $slider->media()->firstOrNew([
                'mediaable_type' => Slider::class,
            ]);

            // Update the media file path
            $media->file_path = $data['image']->store('images', 'public');
            $media->save();
        }
        return $slider;
    }

    /**
     * Delete Slider
     *
     * @param $slider
     * @return void
     */
    function deleteSlider($slider): void
    {
        // Delete the slider
        $slider->delete();
    }
}