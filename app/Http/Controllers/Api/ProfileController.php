<?php

namespace App\Http\Controllers\Api;

use Exception;
use App\Services\ProfileService;
use App\Helpers\ResponseFormatter;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\UpdateUserProfileRequest;
use App\Http\Requests\Api\UpdateUserPasswordRequest;

class ProfileController extends Controller
{
    private ProfileService $profileService;

    public function __construct(ProfileService $profileService)
    {
        $this->profileService = $profileService;
    }
    public function index()
    {
        $user = auth()->guard('api')->user();

        return ResponseFormatter::success($user,"Data profil $user->name");
    }

    public function update(UpdateUserProfileRequest $request)
    {
        $data = $request->validated();

        try {
            $donatur = $this->profileService->update($data);

            return ResponseFormatter::success($donatur, "Data Berhasil Diupdate!");
        } catch (Exception $e) {
            return ResponseFormatter::error($e->getMessage());
        }
    }

    public function updatePassword(UpdateUserPasswordRequest $request)
    {
        $data = $request->validated();

        try {
            $donatur = $this->profileService->updatePassword($data);

            return ResponseFormatter::success($donatur, "Data Berhasil Diupdate!");
        } catch (Exception $e) {
            return ResponseFormatter::error($e->getMessage());
        }
    }
}
