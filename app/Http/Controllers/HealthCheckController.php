<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Http;

use Illuminate\Http\Request;

class HealthCheckController extends Controller
{
    public function index()
    {

        try {
            DB::connection()->getPdo();
            $frontendDB['message'] = 'Frontend Application has successfully connected to the Database.';
            $frontendDB['code'] = 200;

        } catch (\Exception $exception) {
            Log::error($exception->getMessage());
            $frontendDB['message'] = 'Frontend Application failed to connect with the Database.';
            $frontendDB['code'] = 500;
        }

        return response()->json([
            'Frontend Database' => [
                'code' => $frontendDB['code'],
                'message' => $frontendDB['message']
            ]
        ], 200);
        
    }
}
