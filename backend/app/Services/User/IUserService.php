<?php
namespace App\Services\User;

interface IUserService
{
    public function show(int $id);
    public function store(array $data);
}
