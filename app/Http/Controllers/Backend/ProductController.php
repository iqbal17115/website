<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Product\ProductRequest;
use App\Http\Requests\Product\UpdateProductRequest;
use App\Models\Category;
use App\Models\Product;
use App\Services\ProductService;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Lang;

class ProductController extends Controller
{
    protected ProductService $productService;

    public function __construct(ProductService $productService)
    {
        $this->productService = $productService;
    }

    /**
     * List Page
     *
     * @return View|\Illuminate\Foundation\Application|Factory|Application
     */
    public function index(): View|\Illuminate\Foundation\Application|Factory|Application
    {
        try {
            $all_products = Product::all();
            return view('backend.product.index', compact('all_products'));
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'An error occurred while fetching the products: ' . $e->getMessage());
        }
    }

    /**
     * Create Page
     *
     * @return Application|Factory|View|\Illuminate\Foundation\Application
     */
    public function create(): \Illuminate\Foundation\Application|View|Factory|Application
    {
        // Retrieve all categories with their children
        $categories = Category::with('children')->has('parent')->get();

        return view('backend.product.create', compact('categories'));
    }

    /**
     * Store Product
     *
     * @param ProductRequest $request
     * @return RedirectResponse
     */
    public function store(ProductRequest $request): RedirectResponse
    {
        try {
            $this->productService->storeProduct($request->validated());
            return redirect()->route('products.index')->with('success', Lang::get('messages.success.created'));
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'An error occurred while creating the product: ' . $e->getMessage());
        }
    }

    /**
     * Show Page
     *
     * @param Product $product
     * @return View|\Illuminate\Foundation\Application|Factory|Application
     */
    public function show(Product $product): View|\Illuminate\Foundation\Application|Factory|Application
    {
        try {
            return view('backend.product.show', compact('product'));
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'An error occurred while fetching the product: ' . $e->getMessage());
        }
    }

    /**
     * Edit Page
     *
     * @param Product $product
     * @return Application|Factory|View|\Illuminate\Foundation\Application
     */
    public function edit(Product $product): \Illuminate\Foundation\Application|View|Factory|Application
    {
        try {
            // Retrieve all categories with their children
            $categories = Category::with('children')->has('parent')->get();

            return view('backend.product.edit', compact('product', 'categories'));
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'An error occurred while fetching the product: ' . $e->getMessage());
        }
    }

    /**
     * Update Product
     *
     * @param UpdateProductRequest $request
     * @param Product $product
     * @return RedirectResponse
     */
    public function update(UpdateProductRequest $request, Product $product): RedirectResponse
    {
        try {
            $this->productService->updateProduct($product, $request->validated());
            return redirect()->route('products.index')->with('success', Lang::get('messages.success.updated'));
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'An error occurred while creating the product: ' . $e->getMessage());
        }
    }

    /**
     * Delete Product
     *
     * @param Product $product
     * @return RedirectResponse
     */
    public function destroy(Product $product): RedirectResponse
    {
        try {
            $this->productService->deleteProduct($product);
            return redirect()->route('products.index')->with('success', Lang::get('messages.success.deleted'));
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'An error occurred while creating the product: ' . $e->getMessage());
        }
    }
}
