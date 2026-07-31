<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Services\User\IUserService;

class UserController extends Controller
{
    public IUserService $userService;

    public function __construct(IUserService $_userService)
    {
        $this->userService = $_userService;
    }

    public function show(int $id)
    {
        return $user = $this->userService->show($id);
    }

    public function store(Request $request)
    {
        return $user = $this->userService->store($request->all());
    }
}
