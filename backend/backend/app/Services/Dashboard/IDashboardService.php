<?php
namespace App\Services;
use App\Models\User;

interface IDashboardService{
    public function get(user $user);
}
