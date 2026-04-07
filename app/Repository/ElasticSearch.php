<?php

namespace App\Repository;

use Illuminate\Support\Facades\Http;


class ElasticSearch
{
    protected $apiUrl;

    public function __construct()
    {
        $this->apiUrl = urlFixer(env('SEARCH_URL').'/api/v1');
    }

    public function cdmSearch($req)
    {
        $result = [];
        $response = Http::post($this->apiUrl . 'cdm-search', [
            'query' => $req['query'],
            'zip' => $req['zip'],
            'state' => $req['state'],
            'clinicType' => $req['clinicType'],
            'radius' => $req['radius']
        ]);

        $response = checkRequestResponse($response);
        if (!$response) return false;

        if (count($response['hits']['hits']) > 0) {
            foreach ($response['hits']['hits'] as $hit) {
                $obj = $hit['_source'];
                $obj['distance'] = ($hit['sort'][1] ?? 0) * 0.62137119; // km into mi
                $result[] = $obj;
            }
        }

        return $result;
    }

    public function relatedProcedures($req)
    {
        $result = [];
        $response = Http::post($this->apiUrl . 'related-procedures', [
            'query' => $req['query'],
            'zip' => $req['zip'],
            'state' => $req['state']
        ]);

        $response = checkRequestResponse($response);
        if (!$response) return false;

        if (count($response['hits']['hits']) > 0) {
            foreach ($response['hits']['hits'] as $hit) {
                $obj = $hit['_source'];
                $obj['distance'] = ($hit['sort'][1] ?? 0) * 0.62137119; // km into mi
                $result[] = $obj;
            }
        }

        return $result;
    }

    public function clinicProcedures($req)
    {
        $result = [];
        $response = Http::post($this->apiUrl . 'clinic-procedures', [
            'id' => $req['id'],
            'query' => $req['query']
        ]);

        $response = checkRequestResponse($response);
        if (!$response) return false;

        if (count($response['hits']['hits']) > 0) {
            foreach ($response['hits']['hits'] as $hit) {
                $result[] = $hit['_source'];
            }
        }

        return $result;
    }

    public function cdmSuggestion($req)
    {
        $result = [];
        $response1 = Http::post($this->apiUrl . 'description-suggestion', [
            'query' => $req['query']
        ]);

        $response = checkRequestResponse($response1);
        if (!$response) return $response1;

        if (count($response['hits']['hits']) > 0) {
            foreach ($response['hits']['hits'] as $hit) {
                $result[] = $hit['_source'];
            }
        }

        return $result;
    }

    public function hospitalSuggestion($req)
    {
        $result = [];
        $response1 = Http::post($this->apiUrl . 'hospital-suggestion', [
            'query' => $req['query']
        ]);

        $response = checkRequestResponse($response1);
        if (!$response) return $response1;

        if (count($response['hits']['hits']) > 0) {
            foreach ($response['hits']['hits'] as $hit) {
                $obj = $hit['_source'];
                $obj['distance'] = ($hit['sort'][1] ?? 0) * 0.62137119; // km into mi
                $result[] = $obj;
            }
        }

        return $result;
    }

    public function hospitalFind($req)
    {
        $result = [];
        $response1 = Http::post($this->apiUrl . 'hospital-find', [
            'id' => $req['id']
        ]);

        $response = checkRequestResponse($response1);
        if (!$response) return $response1;

        if (count($response['hits']['hits']) > 0) {
            foreach ($response['hits']['hits'] as $hit) {
                $obj = $hit['_source'];
                $obj['distance'] = ($hit['sort'][1] ?? 0) * 0.62137119; // km into mi
                $result[] = $obj;
            }
        }

        return $result;
    }

    public function medicationFind($req)
    {
        $result = [];
        $response1 = Http::post($this->apiUrl . 'medication-find', [
            'key' => $req['key'],
            'value' => $req['value']
        ]);

        $response = checkRequestResponse($response1);
        if (!$response) return $response1;

        if (count($response['hits']['hits']) > 0) {
            foreach ($response['hits']['hits'] as $hit) {
                $result[] = $hit['_source'];
            }
        }

        return $result;
    }

    public function medicationSingleFind($req)
    {
        $result = [];
        $response1 = Http::post($this->apiUrl . 'medication-single-find', [
            'query' => $req['query']
        ]);

        $response = checkRequestResponse($response1);
        if (!$response) return $response1;

        if (count($response['hits']['hits']) > 0) {
            foreach ($response['hits']['hits'] as $hit) {
                $result[] = $hit['_source'];
            }
        }

        return $result;
    }

    public function hospitalGet($req)
    {
        $result = [];
        $response1 = Http::post($this->apiUrl . 'hospital-get', [
            'query' => $req['query'],
            'zip' => $req['zip'],
            'state' => $req['state']
        ]);

        $response = checkRequestResponse($response1);
        if (!$response) return $response1;

        if (count($response['hits']['hits']) > 0) {
            foreach ($response['hits']['hits'] as $hit) {
                $obj = $hit['_source'];
                $obj['distance'] = ($hit['sort'][1] ?? 0) * 0.62137119; // km into mi
                $result[] = $obj;
            }
        }

        return $result;
    }

    public function cptCodeDescription($req)
    {
        $result = [];
        $response1 = Http::post($this->apiUrl . 'cpt-code-description', [
            'query' => $req['query']
        ]);

        $response = checkRequestResponse($response1);
        if (!$response) return $response1;

        if (count($response['hits']['hits']) > 0) {
            foreach ($response['hits']['hits'] as $hit) {
                $result[] = $hit['_source'];
            }
        }

        return $result;
    }

    public function getNdcList($req)
    {
        $result = [];
        $response1 = Http::post($this->apiUrl . 'get-ndc-list', [
            'query' => $req['query']
        ]);

        $response = checkRequestResponse($response1);
        if (!$response) return $response1;

        if (count($response['hits']['hits']) > 0) {
            foreach ($response['hits']['hits'] as $hit) {
                $result[] = $hit['_source'];
            }
        }

        return $result;
    }

    public function geoBoundingBoxProcedures($req)
    {
        $result = [];
        $response1 = Http::post($this->apiUrl . "geo-box-procedures?zip={$req['zip']}", [
            'ne_lat' => $req['ne_lat'],
            'ne_lon' => $req['ne_lon'],
            'sw_lat' => $req['sw_lat'],
            'sw_lon' => $req['sw_lon'],
            'query' => $req['query']
        ]);

        $response = checkRequestResponse($response1);
        if (!$response) {
            return $response1;
        }

        if (count($response['hits']['hits']) > 0) {
            foreach ($response['hits']['hits'] as $hit) {
                $obj = $hit['_source'];
                $obj['distance'] = ($hit['sort'][1] ?? 0) * 0.62137119; // km into mi
                $result[] = $obj;
            }
        }

        return $result;
    }
}
