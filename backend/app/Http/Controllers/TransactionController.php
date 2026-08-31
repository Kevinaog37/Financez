<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreIncomeRequest;
use App\Http\Resources\TransactionResource;
use App\Services\Transactions\ITransactionService;
use Illuminate\Http\JsonResponse;

class TransactionController extends Controller
{
    public function __construct(private readonly ITransactionService $transactionService) {}

    public function store(StoreIncomeRequest $request): JsonResponse
    {
        $transaction = $this->transactionService->recordIncome(
            $request->user(),
            $request->validated(),
        );

        return response()->json([
            'success' => true,
            'message' => 'Ingreso registrado correctamente.',
            'data' => TransactionResource::make($transaction)->resolve(),
        ], 201);
    }
}
