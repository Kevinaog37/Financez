<?php
namespace App\Services\User;

use App\Models\User;
use App\Services\User\IUserService;
use App\Services\Service;
use Illuminate\Support\Facades\Hash;

class UserService extends Service implements IUserService
{
    public function __construct()
    {

    }

    public function show(int $id)
    {
        $user = User::where("id", $id)->first();

        if (empty($user)) {
            return $this->goResponse(false, "User not found.", [], 404);
        }

        return $this->goResponse(true, "User found successfully.", ["user" => $user], 200);
    }

    public function store(array $data)
    {
        try {
            $user = User::create($data);
            if ($user) {
                return $this->goResponse(true, "", ["user" => $user], 201);
            }

            return $this->goResponse(false, "Error while creating user.", [], 200);

        } catch (\Exception $ex) {
            $message = "Error " .  $ex->getCode(). ": " . " an internal error has ocurred.";
            $message = $ex->getMessage();
            return $this->goResponse(false, $message, [], 200);
        }
    }
}
