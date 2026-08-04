<?php
namespace App\Services\Auth;

use App\Models\User;
use App\Services\Auth\IAuthService;
use App\Services\Service;
use Illuminate\Support\Facades\Hash;

class AuthService extends Service implements IAuthService
{
    public function __construct()
    {

    }

    public function login(string $username, string $password)
    {
        $user = User::where("username", $username)->first();
        if ($user && Hash::check($password, $user->password)) {
            //$user->tokens()->delete();
            $token = $user->createToken("login-token")->plainTextToken;
            return $this->goResponse(true, "User logged successfully.", ["user" => $user, "token" => $token], 200);
        }
        return $this->goResponse(false, "Wrong credentials.", [], 404);
    }

    public function get(string $username)
    {
        $user = User::where("username", $username)->first();

        if (empty($user)) {
            return $this->goResponse(false, "User not found.", [], 404);
        }

        return $this->goResponse(true, "User found successfully.", ["user" => $username], 200);
    }

    public function create(array $data)
    {
        try {
            $user = User::create($data);
            if ($user) {
                return $this->goResponse(true, "", $data, 201);
            }

            return $this->goResponse(false, "Error while creating user.", [], 200);

        } catch (\Exception $ex) {
            return $this->goResponse(false, $ex->getMessage(), [], 200);
        }
    }
}
