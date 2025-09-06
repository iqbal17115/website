<?php

namespace App\Services;

use App\Models\Category;
use Exception;

class CategoryService
{
    /**
     * Store Category
     *
     * @param array $data
     * @return mixed
     * @throws Exception
     */
    public function storeCategory(array $data): mixed
    {
        //Add Category
        $category = Category::create($data);

        if (isset($data['image'])) {
            $category->media()->create([
                'mediaable_id' => $category->id,
                // Set the mediaable_id
                'mediaable_type' => Category::class,
                'file_path' => $data['image']->store('images', 'public')
            ]);
        }

        return $category;
    }

    /**
     * Update Category
     *
     * @param $category
     * @param array $data
     * @return mixed|void
     */
    public function updateCategory($category, array $data)
    {
        $category->update($data);
        if (isset($data['image']) && $data['image']) {
            $media = $category->media()->firstOrNew([
                'mediaable_type' => Category::class,
            ]);

            // Update the media file path
            $media->file_path = $data['image']->store('images', 'public');
            $media->save();
        }
        return $category;
    }

    /**
     * Delete Category
     *
     * @param $category
     * @return void
     */
    function deleteSlider($category): void
    {
        // Delete the category
        $category->delete();
    }

    /**
     * Get Category
     *
     * @return mixed
     */
    public function getCategories()
    {
        return Category::whereNull('parent_id')->orderBy('display_order', 'asc')->get();
    }
}
