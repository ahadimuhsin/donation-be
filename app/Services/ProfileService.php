<?php

namespace App\Services;

use App\Models\Donatur;
use Exception;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ProfileService
{
    public function update(array $data)
    {
        $donatur = Donatur::find(auth()->user()->id);

        $file = $data["avatar"] ?? null;

        if($file)
        {
            Storage::disk('public')->delete('donaturs/'.basename($donatur->avatar));
            $file->storeAs('donaturs', $file->hashName(), 'public');
        }

        $donatur->update([
            'name' => $data["name"],
            'avatar' => $file ? $file->hashName() : $donatur->getRawOriginal('avatar')
        ]);

        return $donatur;
    }

    public function updatePassword(array $data)
    {
        $donatur = Donatur::find(auth()->user()->id);

        // compare current password with request password
        if(!Hash::check($data["old_password"], $donatur->password))
        {
            throw new Exception("Current password doesn't match");
        }

        $donatur->update([
            'password' => bcrypt($data["password"])
        ]);

        return $donatur;
    }
}
