<?php

namespace App\Api;

use Exception;
use App\Models\Donatur;
use Symfony\Component\HttpFoundation\Response;


class AuthService
{
    public function register(array $data)
    {
        try {
            $donatur = Donatur::create([
                'name' => $data["name"],
                'email' => $data["email"],
                'password' => bcrypt($data["password"]),
            ]);

            return $donatur;
        } catch (Exception $e) {
            # code...
            throw new Exception($e->getMessage());
        }
    }

    public function login(array $data)
    {
        try {
            $donatur = Donatur::where("email", $data["email"])->first();

            if(!$donatur || !password_verify($data["password"], $donatur->password))
            {
                throw new Exception("Email not found", Response::HTTP_UNAUTHORIZED);
            }

            return $donatur;
        } catch (Exception $e) {
            # code...
            throw new Exception($e->getMessage());
        }
    }
}
