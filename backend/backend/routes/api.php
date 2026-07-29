<?php
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/login', [AuthController::class, 'login']);

Route::get('/dashboard', function (Request $request) {

})->middleware('auth:sanctum');


function toResponse(bool $success, string $message = '', array $data = [], int $errorNumber)
{
    $response = [];
    $response['success'] = $success;
    $response['message'] = $message;
    $response['data'] = $data;
    $response['errorNumber'] = $errorNumber;
    return response()->json();
}
