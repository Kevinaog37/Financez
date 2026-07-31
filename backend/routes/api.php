<?php
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;

Route::get("/", function () {
    return json_encode(["response" => "Hello World"]);
});

/*Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');*/

//Auth routes
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);

//Users routes
Route::get("/users", [UserController::Class, "index"])->middleware('auth:sanctum');
Route::get("/users/{id}", [UserController::Class, "show"])->middleware('auth:sanctum');
Route::post("/users", [UserController::class, 'store']);

//Dashboard routes
Route::get('/dashboard', function (Request $request) {

})->middleware('auth:sanctum');
