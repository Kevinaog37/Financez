<?php
namespace App\Services;
use App\Models\User;

interface ITransactionService{
    public function get(user $user);
}
