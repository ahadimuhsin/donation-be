<?php

namespace App\Services;

use App\Models\Donatur;

class DonaturService
{
    public function index(array $requestFilters)
    {
        $donaturs = Donatur::latest()->filter($requestFilters)->paginate(10);

        return $donaturs;
    }
}
