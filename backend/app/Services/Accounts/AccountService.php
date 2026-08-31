<?php

namespace App\Services\Accounts;

use App\Models\Account;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class AccountService implements IAccountService
{
    public function create(User $user, array $data): Account
    {
        return DB::transaction(function () use ($user, $data) {
            $account = Account::create([
                'name' => $data['name'],
                'logo' => $data['logo'] ?? null,
                'currency' => $data['currency'],
                'status' => 'active',
            ]);

            $user->accounts()->attach($account, ['role' => 'owner']);

            $account = $user->accounts()
                ->whereKey($account->id)
                ->firstOrFail();
            $account->setAttribute('balance', '0.00');

            return $account;
        });
    }

    public function listForUser(User $user): Collection
    {
        return $user->accounts()
            ->select('accounts.*')
            ->selectSub(function ($query) {
                $query->from('transaction_entries')
                    ->selectRaw("COALESCE(SUM(CASE WHEN direction = 'inflow' THEN amount ELSE -amount END), 0)")
                    ->whereColumn('transaction_entries.account_id', 'accounts.id');
            }, 'balance')
            ->where('accounts.status', 'active')
            ->orderBy('accounts.name')
            ->get();
    }
}
