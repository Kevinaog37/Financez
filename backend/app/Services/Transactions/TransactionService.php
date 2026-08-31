<?php

namespace App\Services\Transactions;

use App\Models\Account;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\DB;

class TransactionService implements ITransactionService
{
    public function recordIncome(User $user, array $data): Transaction
    {
        $account = Account::findOrFail($data['account_id']);

        $canRecordTransactions = $account->users()
            ->whereKey($user->id)
            ->wherePivotIn('role', ['owner', 'editor'])
            ->exists();

        if (! $canRecordTransactions) {
            throw new AuthorizationException('No tienes permiso para registrar movimientos en esta cuenta.');
        }

        return DB::transaction(function () use ($user, $data, $account) {
            $transaction = Transaction::create([
                'type' => 'income',
                'description' => $data['description'] ?? null,
                'occurred_on' => $data['occurred_on'],
                'created_by_user_id' => $user->id,
            ]);

            $transaction->entries()->create([
                'account_id' => $account->id,
                'direction' => 'inflow',
                'amount' => $data['amount'],
            ]);

            return $transaction->load('entries.account');
        });
    }
}
