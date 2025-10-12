<?php
namespace PayMongo;

class PayMongo
{
    public static $apiKey;

    public static function setApiKey($apiKey)
    {
        self::$apiKey = $apiKey;
    }
}

class Source
{
    public static function create($params)
    {
        $url = 'https://api.paymongo.com/v1/sources';
        $headers = [
            'Content-Type: application/json',
            'Authorization: Basic ' . base64_encode(PayMongo::$apiKey),
        ];
        $data = [
            'data' => [
                'attributes' => $params,
            ],
        ];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        $result = curl_exec($ch);
        curl_close($ch);

        return json_decode($result)->data;
    }
}