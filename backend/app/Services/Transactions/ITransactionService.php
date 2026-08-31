<?php

namespace App\Services\Transactions;

use App\Models\Transaction;
use App\Models\User;

interface ITransactionService
{
    public function recordIncome(User $user, array $data): Transaction;
}
