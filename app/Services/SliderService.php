<?php

namespace App\Services;

use App\Models\Slider;
use App\Models\Donation;
use Illuminate\Support\Facades\Storage;

class SliderService
{
    public function index()
    {
        $sliders = Slider::latest()->paginate(5);
        return $sliders;
    }

    public function store(array $request)
    {
        $image = $request['image'];
        $image->storeAs('sliders', $image->hashName(), 'public');

        $slider = Slider::create([
            'image'  => $image->hashName(),
            'link'   => $request["link"],
        ]);

        return $slider;
    }

    public function destroy($id)
    {
        $slider = Slider::findOrFail($id);
        Storage::disk('public')->delete('sliders/'.basename($slider->image));
        return $slider->delete();
    }
}
