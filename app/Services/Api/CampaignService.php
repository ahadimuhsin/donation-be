<?php

namespace App\Services\Api;

use Exception;
use App\Models\Campaign;
use App\Models\Category;
use App\Models\Donation;

class CampaignService{
    public function index(array $data)
    {
        $campaigns = Campaign::with(['user', 'sumDonation'])
        ->when($data["q"] ?? null, function($query) use($data){
            $query->where("title", "like", "%".$data["q"]."%");
        })
        ->latest()
        ->paginate(5);

        return $campaigns;
    }

    public function show(string $slug)
    {
        try {
            $campaign = Campaign::with(["user:id,name,email,avatar", "sumDonation"])->where("slug", $slug)->first();

            $donations = Donation::with("donatur")
            ->where("campaign_id", $campaign->id)
            ->where("status", "success")
            ->latest()
            ->get();

            return ["campaign" => $campaign, "donations" => $donations];

        } catch (Exception $e) {

            throw new Exception($e->getMessage());

        }
    }
}
