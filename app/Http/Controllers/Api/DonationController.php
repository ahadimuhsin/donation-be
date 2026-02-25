<?php

namespace App\Http\Controllers\Api;

use App\Helpers\ResponseFormatter;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Services\Api\DonationService;

class DonationController extends Controller
{
    private DonationService $donationService;
    public function __construct(DonationService $donationService)
    {
        $this->donationService = $donationService;
    }

    public function index()
    {
        $donations = $this->donationService->index();

        return ResponseFormatter::success($donations, "List Donations");
    }

    public function store(Request $request)
    {
        $data = $request->all();

        $donation = $this->donationService->store($data);

        return ResponseFormatter::success($donation, "Donation Created");
    }

    public function notificationHandler(Request $request)
    {
        $donation = $this->donationService->notificationHandler($request);
    }
}
