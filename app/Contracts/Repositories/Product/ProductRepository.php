<?php

namespace App\Contracts\Repositories\Product;

use App\Contracts\Interfaces\Product\ProductInterface;
use Illuminate\Pagination\LengthAwarePaginator;
use App\Contracts\Repositories\BaseRepository;
use App\Models\Product;

class ProductRepository extends BaseRepository implements ProductInterface
{
    public function __construct(Product $model)
    {
        $this->model = $model;
    }

    public function paginate(int $perPage = 10, int $page = 1, array $filters = []): LengthAwarePaginator
    {
        $query = $this->model
            ->query()
            ->orderByDesc('created_at');

        if (!empty($filters['search'])) {
            $query->where('name', 'like', '%' . $filters['search'] . '%');
        }

        return $query->paginate($perPage, ['*'], 'page', $page);
    }

    public function restore(string $id): mixed
    {
        $model = $this->model->query()->withTrashed()->findOrFail($id);
        $model->restore();
        return $model;
    }
}
