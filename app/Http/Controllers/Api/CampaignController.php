<?php

namespace App\Http\Controllers\Api;

use App\Helpers\ResponseFormatter;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\Api\CampaignService as ApiCampaignService;
use Exception;

class CampaignController extends Controller
{
    private ApiCampaignService $apiCampaignService;
    public function __construct(ApiCampaignService $apiCampaignService)
    {
        $this->apiCampaignService = $apiCampaignService;
    }
    public function index(Request $request)
    {
        $keyword = $request->only("q");
        
        $campaigns = $this->apiCampaignService->index($keyword);

        return ResponseFormatter::success($campaigns, "List Campaigns");
    }

    public function show(string $slug)
    {
        try {
            $data = $this->apiCampaignService->show($slug);

            return ResponseFormatter::success($data, "List Data");
        } catch (Exception $e) {
            return ResponseFormatter::error($e->getMessage());
        }
    }
}
