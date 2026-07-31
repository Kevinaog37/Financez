<?php
namespace App\Services\Auth;

interface IAuthService
{
    public function login(string $username, string $password);
    public function get(String $username);
    public function create(Array $data);
}
