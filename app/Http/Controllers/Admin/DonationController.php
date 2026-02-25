<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Services\DonationService;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\FilterDonationRequest;

class DonationController extends Controller
{
    private DonationService $donationService;
    public function __construct(DonationService $donationService)
    {
        $this->donationService = $donationService;
    }

    public function index()
    {
        return view('admin.donations.index');
    }

    public function filter(FilterDonationRequest $request)
    {
        $data = $request->validated();

        $response = $this->donationService->filter($data);

        return view('admin.donations.index', compact('donations', 'total'));
    }
}
