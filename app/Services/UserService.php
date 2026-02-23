<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Contracts\Debug\ExceptionHandler;
use Illuminate\Support\Facades\Hash;

class UserService
{
    public function registerUser(array $inputs)
    {
        try{
            $input['password'] = Hash::make($inputs['password']);
            $user = User::create($inputs);

        }catch (\Throwable $th){
            app()[ExceptionHandler::class]->report($th);
            return [
                'success' => false,
                'data' => $th->getMessage()
            ];
        }

        return [
            'success' => true,
            'data' => $user
        ];
    }
}
