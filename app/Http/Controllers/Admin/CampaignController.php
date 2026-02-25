<?php

namespace App\Http\Controllers\Admin;

use Exception;
use App\Models\Campaign;
use App\Models\Category;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Services\CampaignService;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\Admin\StoreCampaignRequest;
use App\Http\Requests\Admin\UpdateCampaignRequest;

class CampaignController extends Controller
{
    private CampaignService $campaignService;
    public function __construct(CampaignService $campaignService)
    {
        $this->campaignService = $campaignService;
    }
    public function index(Request $request)
    {
        $requestFilters = $request->only(["q"]);
        $campaigns = $this->campaignService->index($requestFilters);

        return view('admin.campaign.index', compact('campaigns'));
    }

    public function create()
    {
        $categories = Category::latest()->get();
        return view('admin.campaign.create', compact('categories'));
    }

    public function store(StoreCampaignRequest $request)
    {
       $data = $request->validated();

       try {
        $this->campaignService->storeCampaign($data);
       } catch (Exception $e) {
        return redirect()->route('admin.campaign.index')->with(['error' => 'Data Gagal Disimpan!']);
       }

       return redirect()->route('admin.campaign.index')->with(['success' => 'Data Berhasil Disimpan!']);
    }

    public function edit(Campaign $campaign)
    {
        $categories = Category::latest()->get();
        return view('admin.campaign.edit', compact('campaign', 'categories'));
    }

    public function update(UpdateCampaignRequest $request, Campaign $campaign)
    {
        $data = $request->validated();

        try {
            $this->campaignService->updateCampaign($data, $campaign);
        } catch (Exception $e) {
            return redirect()->route('admin.campaign.index')->with(['error' => 'Data Gagal Diupdate!']);
        }

        return redirect()->route('admin.campaign.index')->with(['success' => 'Data Berhasil Diupdate!']);
    }

    /**
     * destroy
     *
     * @param  mixed $id
     * @return void
     */
    public function destroy($id)
    {
        try {
            $this->campaignService->delete($id);
        } catch (Exception $e) {
            # code...
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ]);
        }

        return response()->json([
            'status' => 'success'
        ]);
    }
}
