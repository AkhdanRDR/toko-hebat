<?php

namespace App\Http\Handlers\Auth;

use App\Contracts\Interfaces\User\XUserInterface;

class XAuthHandler
{
    public function __construct(private XUserInterface $userRepository)
    {
        //
    }

    public function register(array $data): mixed
    {
        $user = $this->userRepository->store($data);
        $user->assignRole('guest');

        return $user;
    }

    public function login(array $data): array
    {
        $user = $this->userRepository->showByEmail($data['email']);
        $token = $user->createToken('auth_token')->plainTextToken;
        $user->token = $token;

        return $user->toArray();
    }
}
