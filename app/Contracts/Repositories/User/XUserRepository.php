<?php

namespace App\Contracts\Repositories\User;

use App\Contracts\Interfaces\User\XUserInterface;
use Illuminate\Pagination\LengthAwarePaginator;
use App\Contracts\Repositories\BaseRepository;
use App\Models\XUser;

class XUserRepository extends BaseRepository implements XUserInterface
{
    public function __construct(XUser $model)
    {
        $this->model = $model;
    }

    public function paginate(int $perPage = 10, int $page = 1, array $filters = []): LengthAwarePaginator
    {
        $query = $this->model
            ->query()
            ->with('roles')
            ->orderByDesc('created_at');

        if (!empty($filters['search'])) {
            $query->where('name', 'like', '%' . $filters['search'] . '%');
        }

        if (!empty($filters['email'])) {
            $query->where('email', 'like', '%' . $filters['email'] . '%');
        }

        if (!empty($filters['role'])) {
            $query->whereHas('roles', function ($q) use ($filters) {
                $q->where('name', $filters['role']);
            });
        }

        return $query->paginate($perPage, ['*'], 'page', $page);
    }

    public function restore(string $id): mixed
    {
        $model = $this->model->query()->withTrashed()->findOrFail($id);
        $model->restore();
        return $model;
    }

    public function showByEmail(string $email): mixed
    {
        return $this->model->query()->where('email', $email)->firstOrFail();
    }
}
