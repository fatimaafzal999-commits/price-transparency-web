<?php 

namespace App\Repository;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Facades\Log;


class Procedure 
{

    private $headers = [];

    public function __construct(ElasticSearch $es)
    {
        $this->headers = ['Content-Type' => 'application/json','access-token' => env('API_ACCESS_TOKEN')];
    }

    public static function exist($id)
    {
        $procedure = [];

        try{
            //Fetching data from APIs
            $procedure = Http::withHeaders(['Content-Type' => 'application/json','access-token' => env('API_ACCESS_TOKEN')])->get(env('BACKEND_URL')."/api/v1/procedure-detail/" . $id);
         
            $procedure = checkRequestResponse($procedure);

            if(!$procedure){
                return [
                    'status' => false,
                    'data' => '', 
                    'message' => 'Procedure is missing or something went wrong.'
                ];
            }

            return $procedure['data'] ?? [];

        }catch (\Exception $exception){
            Log::error($exception->getMessage());
            return [
                'status' => false,
                'data' => '', 
                'message' => 'Something went wrong.'
            ];
        }

    }
}