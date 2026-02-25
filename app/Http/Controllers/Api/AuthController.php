<?php

namespace App\Http\Controllers\Api;

use Exception;
use App\Api\AuthService;
use Illuminate\Http\Request;
use App\Helpers\ResponseFormatter;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\LoginRequest;
use App\Http\Requests\Api\RegisterRequest;

class AuthController extends Controller
{
    private AuthService $authService;

    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }

    public function register(RegisterRequest $request)
    {
        $data = $request->validated();

        $donatur = $this->authService->register($data);

        if(!$donatur)
        {
            return ResponseFormatter::error('Register failed');
        }

        return ResponseFormatter::successAuth($donatur, "Register Success", $donatur->createToken('authToken')->accessToken);
    }

    public function login(LoginRequest $request)
    {
        $data = $request->validated();

        try{
            $donatur = $this->authService->login($data);
        }
        catch(Exception $e)
        {
            return ResponseFormatter::error($e->getMessage());
        }

        return ResponseFormatter::successAuth($donatur, "Login success", $donatur->createToken('authToken')->accessToken);


    }

    public function logout(Request $request)
    {
        $removeToken = $request->user()->tokens()->delete();

        if($removeToken)
        {
            return ResponseFormatter::success(data: null, message: "Logout success");
        }
    }
}
