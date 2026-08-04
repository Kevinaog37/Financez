<?php
namespace App\Http\Controllers;
use App\Services\Auth\IAuthService;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public IAuthService $authService;

    public function __construct(IAuthService $_authService)
    {
        $this->authService = $_authService;
    }

    public function login(Request $request)
    {
        $username = $request->input("username");
        $password = $request->input("password");
        $response = $this->authService->login($username, $password);
        return $response;
    }

    public function logout(Request $request){
        //$response = $this->authService->logout($request);
    }
}
