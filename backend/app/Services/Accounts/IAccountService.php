<?php

namespace App\Services\Accounts;

use App\Models\Account;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

interface IAccountService
{
    public function create(User $user, array $data): Account;

    public function listForUser(User $user): Collection;
}
