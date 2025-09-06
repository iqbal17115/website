<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Category\CategoryRequest;
use App\Http\Requests\Category\CategoryUpdateRequest;
use App\Models\Category;
use App\Services\CategoryService;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Lang;

class CategoryController extends Controller
{
    protected CategoryService $categoryService;

    public function __construct(CategoryService $categoryService)
    {
        $this->categoryService = $categoryService;
    }

    /**
     * List Page
     *
     * @return View|\Illuminate\Foundation\Application|Factory|Application
     */
    public function index(): View|\Illuminate\Foundation\Application|Factory|Application
    {
        try {
            $categories = Category::all();
            return view('backend.category.index', compact('categories'));
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'An error occurred while fetching the category: ' . $e->getMessage());
        }
    }

    /**
     * Create Page
     *
     * @return Application|Factory|View|\Illuminate\Foundation\Application
     */
    public function create(): \Illuminate\Foundation\Application|View|Factory|Application
    {
        // Retrieve all parent categories where parent_id is null
        $parentCategories = Category::whereNull('parent_id')->get();

        return view('backend.category.create', compact('parentCategories'));
    }

    /**
     * Store Category
     *
     * @param CategoryRequest $request
     * @return RedirectResponse
     */
    public function store(CategoryRequest $request): RedirectResponse
    {
        try {
            $this->categoryService->storeCategory($request->validated());
            return redirect()->route('categories.index')->with('success', Lang::get('messages.success.created'));
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'An error occurred while creating the category: ' . $e->getMessage());
        }
    }

    /**
     * Show Page
     *
     * @param Category $category
     * @return View|\Illuminate\Foundation\Application|Factory|Application
     */
    public function show(Category $category): View|\Illuminate\Foundation\Application|Factory|Application
    {
        try {
            return view('backend.category.show', compact('category'));
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'An error occurred while fetching the category: ' . $e->getMessage());
        }
    }

    /**
     * Edit Page
     *
     * @param Category $category
     * @return Application|Factory|View|\Illuminate\Foundation\Application
     */
    public function edit(Category $category): \Illuminate\Foundation\Application|View|Factory|Application
    {
        try {
            // Retrieve all parent categories where parent_id is null
            $parentCategories = Category::whereNull('parent_id')->get();

            return view('backend.category.edit', compact('category', 'parentCategories'));
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'An error occurred while fetching the category: ' . $e->getMessage());
        }
    }

    /**
     * Update Category
     *
     * @param CategoryUpdateRequest $request
     * @param Category $category
     * @return RedirectResponse
     */
    public function update(CategoryUpdateRequest $request, Category $category): RedirectResponse
    {
        try {
            $this->categoryService->updateCategory($category, $request->validated());
            return redirect()->route('categories.index')->with('success', Lang::get('messages.success.updated'));
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'An error occurred while creating the Category: ' . $e->getMessage());
        }
    }

    /**
     * Delete Category
     *
     * @param Category $category
     * @return RedirectResponse
     */
    public function destroy(Category $category): RedirectResponse
    {
        try {
            $this->categoryService->deleteSlider($category);
            return redirect()->route('categories.index')->with('success', Lang::get('messages.success.deleted'));
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'An error occurred while creating the Category: ' . $e->getMessage());
        }
    }
}
