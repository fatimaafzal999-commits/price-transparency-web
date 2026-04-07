<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Redis;

class User
{
    public static function generateApiToken()
    {
        try {
            $response = Http::post(env('API_URL') . 'user-login', [
                'email' => env('TEST_USER'),
                'password' => env('TEST_PASSWORD')
            ]);

            if ($response->ok()) {
                $responseContent = json_decode($response->getBody()->getContents());

                Redis::set('apiToken', $responseContent->success->token ?? '', 'EX', env('REDIS_EXPIRE') ?? 432000);

                return true;
            }
            else{
                return false;
            }

        } catch (\Exception $th) {
            Log::error($th->getMessage());
            return false;
        }
    }

}
