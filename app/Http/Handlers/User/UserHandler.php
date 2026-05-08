<?php

namespace App\Http\Handlers\User;

use App\Contracts\Interfaces\User\UserInterface;

class UserHandler
{
    public function __construct(private UserInterface $userRepository)
    {
    }

    public function store(array $data): mixed
    {
        $user = $this->userRepository->store([
            ...$data,
            'password' => bcrypt($data['password'])
        ]);
        $user->assignRole('member');

        return $user;
    }

    public function update(mixed $id, array $data): mixed
    {
        if (!empty($data['password'])) {
            $data['password'] = bcrypt($data['password']);
        }

        return $this->userRepository->update($id, $data);
    }
}
