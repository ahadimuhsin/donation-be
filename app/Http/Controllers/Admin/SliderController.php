<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Services\SliderService;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreSliderRequest;

class SliderController extends Controller
{
    private SliderService $sliderService;

    public function __construct(SliderService $sliderService)
    {
        $this->sliderService = $sliderService;
    }

    public function index()
    {
        $sliders = $this->sliderService->index();
        return view('admin.slider.index', compact('sliders'));
    }

    public function store(StoreSliderRequest $request)
    {
        $data = $request->validated();
        $saveSlider = $this->sliderService->store($data);

        if(!$saveSlider) {
            return redirect()->route('admin.slider.index')->with(['error' => 'Data Gagal Disimpan!']);
        }
        return redirect()->route('admin.slider.index')->with(['success' => 'Data Berhasil Disimpan!']);
    }

    public function destroy($id)
    {
        $processDelete = $this->sliderService->destroy($id);
        
        if(!$processDelete) {
            return response()->json([
                "status" => "error"
            ]);
        }

        return response()->json([
            "status" => "success"
        ]);
    }
}
