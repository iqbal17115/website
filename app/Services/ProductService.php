<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Product;
use Exception;
use Illuminate\Database\Eloquent\Collection;

class ProductService
{
    /**
     * Get Products By Type
     *
     * @param null $types
     * @param null $limit
     * @return array|Collection
     */
    public function getProductsByType($types = null, $limit = null): array|Collection
    {
        return Product::when($types !== null, function ($query) use ($types) {
            return $query->whereIn("type", $types);
        })
            ->when($limit !== null, function ($query) use ($limit) {
                return $query->limit($limit);
            })
            ->latest('created_at')
            ->get()
            ->groupBy('type');
    }

    /**
     * Store Product
     *
     * @param array $data
     * @return mixed
     * @throws Exception
     */
    public function storeProduct(array $data): mixed
    {
        //Add Product
        $content = Product::create($data);

        //Image Upload
        if (isset($data['image']) && is_array($data['image'])) {
            foreach ($data['image'] as $image) {
                if ($image->isValid()) {
                    $content->media()->create([
                        'mediaable_id' => $content->id,
                        // Set the mediaable_id
                        'mediaable_type' => Product::class,
                        'file_path' => $image->store('images', 'public')
                    ]);
                }
            }
        }

        return $content;
    }

    /**
     * Update Product
     *
     * @param $product
     * @param array $data
     * @return mixed|void
     */
    public function updateProduct($product, array $data)
    {
        $product->update($data);

        if (isset($data['image']) && is_array($data['image'])) {
            foreach ($data['image'] as $image) {
                if ($image->isValid()) {
                    $media = $product->media()->create([
                        'mediaable_type' => Product::class,
                        'file_path' => $image->store('images', 'public')
                    ]);

                    // Update the media file path for each image
                    $media->save();
                }
            }
        }
        return $product;
    }

    /**
     * Delete Product
     *
     * @param $product
     * @return void
     */
    function deleteProduct($product): void
    {
        // Delete the associated media file
        $product->media()->delete();

        // Delete the product, goods, accessory
        $product->delete();
    }

    public function getProductsByCategory($categoryName)
    {
        // Fetch the category and load its child categories
        $category = Category::with('children')->where('name', $categoryName)->first();

        // Initialize an array with the current category ID
        $categoryIds = [$category->id];

        // Get the children categories as a collection
        $childCategories = $category->children;

        // Check if the collection of child categories is not empty
        if ($childCategories->isNotEmpty()) {
            // Merge the child category IDs into the array
            $categoryIds = array_merge($categoryIds, $childCategories->pluck('id')->toArray());
        }

        // Retrieve products based on the collected category IDs
        return Product::query()->whereIn('category_id', $categoryIds)->paginate(10);
    }
}
