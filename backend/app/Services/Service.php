<?php
namespace App\Services;

class Service
{
    function goResponse(bool $success, string $message = '', array $data = [], int $errorNumber)
    {
        $response = [];
        $response['success'] = $success;
        $response['message'] = $message;
        $response['data'] = $data;
        $response['errorNumber'] = $errorNumber;
        return response()->json($response, $errorNumber);
    }
}
