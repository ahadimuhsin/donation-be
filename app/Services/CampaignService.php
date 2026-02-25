<?php

namespace App\Services;

use App\Models\Campaign;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class CampaignService
{
    public function index(array $requestFilters)
    {
        $campaigns = Campaign::with('category')->latest()
        ->filter($requestFilters)->paginate(10);

        return $campaigns;
    }

    public function storeCampaign(array $request)
    {
        $image = $request['image'];
        $image->storeAs('campaigns', $image->hashName(), 'public');

        $campaign = Campaign::create([
           'user_id' => auth()->id(),
           'title' => $request["title"],
           'slug' => Str::slug($request["title"]),
           'category_id' => $request["category_id"],
           'target_donation' => $request["target_donation"],
           'max_date' => $request["max_date"],
           'description' => $request["description"],
           'image' => $image->hashName()
        ]);

        return $campaign;
    }

    public function updateCampaign(array $request, Campaign $campaign)
    {
        $file = $request["image"] ?? null;

        if($file)
        {
            Storage::disk('public')->delete('campaigns/'.basename($campaign->image));
            $file->storeAs('campaigns', $file->hashName(), 'public');
        }
        $campaign->update([
            "title" => $request["title"],
            "slug" => Str::slug($request["title"]),
            "category_id" => $request["category_id"],
            "target_donation" => $request["target_donation"],
            "max_date" => $request["max_date"],
            "description" => $request["description"],
            "image" => $file ? $file->hashName() : $campaign->getRawOriginal('image'),
            "user_id" => auth()->id()
        ]);

        return $campaign;
    }

    public function delete($id)
    {
        $campaign = Campaign::findOrFail($id);
        Storage::disk('public')->delete('campaigns/'.basename($campaign->image));
        return $campaign->delete();
    }
}
