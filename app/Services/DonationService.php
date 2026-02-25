<?php

namespace App\Services;

use App\Models\Donation;

class DonationService
{
    public function filter(array $request)
    {
        $dateFrom = $request["date_from"];
        $dateTo = $request["date_to"];

        $donations = Donation::where("status", "success")
        ->whereBetween("created_at", [$dateFrom, $dateTo])
        ->get();

        $total = Donation::where("status", "success")
        ->whereBetween("created_at", [$dateFrom, $dateTo])
        ->sum("amount");

        return [$donations, $total];
    }
}
