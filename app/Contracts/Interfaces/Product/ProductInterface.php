<?php

namespace App\Contracts\Interfaces\Product;

use Illuminate\Pagination\LengthAwarePaginator;
use App\Contracts\Interfaces\BaseInterface;

interface ProductInterface extends BaseInterface
{
    public function paginate(int $perPage = 10, int $page = 1, array $filters = []): LengthAwarePaginator;
    public function restore(string $id): mixed;
}
