<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Slider\SliderRequest;
use App\Http\Requests\Slider\UpdateSliderRequest;
use App\Models\Slider;
use App\Services\SliderService;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Lang;

class SliderController extends Controller
{
    protected SliderService $sliderService;

    public function __construct(SliderService $sliderService)
    {
        $this->sliderService = $sliderService;
    }

    /**
     * List Page
     *
     * @return View|\Illuminate\Foundation\Application|Factory|Application
     */
    public function index(): View|\Illuminate\Foundation\Application|Factory|Application
    {
        try {
            $sliders = Slider::all();
            return view('backend.slider.index', compact('sliders'));
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'An error occurred while fetching the slider: ' . $e->getMessage());
        }
    }

    /**
     * Create Page
     *
     * @return Application|Factory|View|\Illuminate\Foundation\Application
     */
    public function create(): \Illuminate\Foundation\Application|View|Factory|Application
    {
        return view('backend.slider.create');
    }

    /**
     * Store Slider
     *
     * @param SliderRequest $request
     * @return RedirectResponse
     */
    public function store(SliderRequest $request): RedirectResponse
    {
        try {
            $this->sliderService->storeSlider($request->validated());
            return redirect()->route('sliders.index')->with('success', Lang::get('messages.success.created'));
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'An error occurred while creating the slider: ' . $e->getMessage());
        }
    }

    /**
     * Show Page
     *
     * @param Slider $slider
     * @return View|\Illuminate\Foundation\Application|Factory|Application
     */
    public function show(Slider $slider): View|\Illuminate\Foundation\Application|Factory|Application
    {
        try {
            return view('backend.slider.show', compact('slider'));
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'An error occurred while fetching the slider: ' . $e->getMessage());
        }
    }

    /**
     * Edit Page
     *
     * @param Slider $slider
     * @return Application|Factory|View|\Illuminate\Foundation\Application
     */
    public function edit(Slider $slider): \Illuminate\Foundation\Application|View|Factory|Application
    {
        try {
            return view('backend.slider.edit', compact('slider'));
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'An error occurred while fetching the slider: ' . $e->getMessage());
        }
    }

    /**
     * Update Slider
     *
     * @param SliderRequest $request
     * @param Slider $slider
     * @return RedirectResponse
     */
    public function update(UpdateSliderRequest $request, Slider $slider): RedirectResponse
    {
        try {
            $this->sliderService->updateSlider($slider, $request->validated());
            return redirect()->route('sliders.index')->with('success', Lang::get('messages.success.updated'));
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'An error occurred while creating the Slider: ' . $e->getMessage());
        }
    }

    /**
     * Delete Slider
     *
     * @param Slider $slider
     * @return RedirectResponse
     */
    public function destroy(Slider $slider): RedirectResponse
    {
        try {
            $this->sliderService->deleteSlider($slider);
            return redirect()->route('sliders.index')->with('success', Lang::get('messages.success.deleted'));
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'An error occurred while creating the slider: ' . $e->getMessage());
        }
    }
}