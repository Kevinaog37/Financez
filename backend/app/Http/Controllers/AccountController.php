<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAccountRequest;
use App\Http\Resources\AccountResource;
use App\Services\Accounts\IAccountService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AccountController extends Controller
{
    public function __construct(private readonly IAccountService $accountService) {}

    public function index(Request $request): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => AccountResource::collection($this->accountService->listForUser($request->user()))->resolve(),
        ]);
    }

    public function store(StoreAccountRequest $request): JsonResponse
    {
        $account = $this->accountService->create($request->user(), $request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Cuenta creada correctamente.',
            'data' => AccountResource::make($account)->resolve(),
        ], 201);
    }
}
