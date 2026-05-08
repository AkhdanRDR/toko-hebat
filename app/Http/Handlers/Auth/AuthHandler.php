<?php

namespace App\Http\Handlers\Auth;

use App\Contracts\Interfaces\User\UserInterface;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Support\Facades\Auth;

class AuthHandler
{
    public function __construct(private UserInterface $userRepository)
    {
        //
    }

    public function register(array $data): mixed
    {
        if (!empty($data['password'])) {
            $data['password'] = bcrypt($data['password']);
        }

        $user = $this->userRepository->store($data);
        $user->assignRole('guest');

        return $user;
    }

    public function login(array $data): array
    {
        $user = $this->userRepository->showByEmail($data['email']);

        if (!Auth::attempt($data)) {
            throw new AuthenticationException('Email atau password salah');
        }

        $user = Auth::user();
        $token = $user->createToken('auth_token')->plainTextToken;
        $user->token = $token;

        return $user->toArray();
    }
}
