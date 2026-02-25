<?php

namespace App\Http\Controllers\Admin;

use App\Models\Donatur;
use Illuminate\Http\Request;
use App\Services\DonaturService;
use App\Http\Controllers\Controller;

class DonaturController extends Controller
{
    private DonaturService $donaturService;
    public function __construct(DonaturService $donaturService)
    {
        $this->donaturService = $donaturService;
    }
    public function index(Request $request)
    {
        $requestFilters = $request->only(["q"]);
        $donaturs = $this->donaturService->index($requestFilters);

        return view('admin.donatur.index', compact('donaturs'));
    }
}
