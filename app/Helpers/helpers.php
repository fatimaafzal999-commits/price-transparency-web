<?php


if (!function_exists('checkRequestResponse')) {
    function checkRequestResponse($response){
        if($response->status() == 200){
            return $response->json();
        }

        \Session::flash('error','Something went wrong.');
        \Log::error($response->body());
        if(env('APP_DEBUG')){
            dd($response->body());
        }
        return false;
    }
}

if (!function_exists('routeDecider')) {
    function routeDecider(){
        if (auth()->user()->hasRole('administrator')) {
            return 'admin';
        }
        else if (auth()->user()->hasRole('agent')) {
            return 'agent';
        }
        else {
            return 'default';
        }
    }
}


if (!function_exists('csvToArray')) {
    function csvToArray($filename = '', $delimiter = ',')
    {
        if (!file_exists($filename) || !is_readable($filename)){
            return false;
        }

        $header = null;
        $data = array();
        if (($handle = fopen($filename, 'r')) !== false)
        {
            while (($row = fgetcsv($handle, 1000, $delimiter)) !== false)
            {
                if (!$header){
                    $header = $row;
                }
                else {
                    $data[] = array_combine($header, $row);
                }
            }
            fclose($handle);
        }

        return $data;
    }
}

if (!function_exists('urlFixer')) {
    function urlFixer($url) {

        if (substr($url , -1) != '/') {
           return $url . '/';
        }
        return $url;
    }
}

if (!function_exists('hospitalInitials')) {
    function hospitalInitials($name) {
        $initials = explode(' ',$name);
        $initials = substr(isset($initials[0]) ? $initials[0] : '',0,1).substr(isset($initials[1]) ? $initials[1] : '',0,1);
        return $initials;
    }
}

if (!function_exists('phoneFormat')) {
    function phoneFormat($number) {
        $number = preg_replace('/[^0-9]/', '', $number);
        return "(".substr($number, 0, 3).") ".substr($number, 3, 3)."-".substr($number,6);

    }
}

if (!function_exists('getZipCodeData')) {
    function getZipCodeData($zip = NULL, $state = NULL, $city = NULL){
        set_time_limit(0);
        $file = public_path('zip_code_database.csv');
        $records = collect(csvToArray($file));
        if($zip){
            $records = $records->where('zip',$zip);
        }

        if($state){
            $records = $records->where('state_id',$state);
        }

        if($city){
            $records = $records->where('city',$city);
        }
        return $records->first();
    }
}


if (!function_exists('getStates')) {
    function getStates(){
        set_time_limit(0);
        $states = file_get_contents('us_states.json');
        $states = json_decode($states, true);
        return collect($states);
    }
}


if (!function_exists('getStateName')) {
    function getStateName($state){
        set_time_limit(0);
        $file = public_path('zip_code_database.csv');
        $records = collect(csvToArray($file));
        $records = $records->where('state_id', $state);
        
        return $records->first()['state_name'] ?? '';
         
    }
}

