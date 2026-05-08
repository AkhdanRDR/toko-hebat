<?php

namespace App\Http\Controllers\Admin;

use App\Contracts\Interfaces\Product\ProductInterface;
use App\Contracts\Interfaces\User\UserInterface;
use App\Helpers\BaseResponse;
use App\Http\Controllers\Controller;
use App\Helpers\ExceptionMapper;
use App\Http\Resources\Admin\AdminResource;

class AdminController extends Controller
{
    public function __construct(
        private UserInterface $userRepository,
        private ProductInterface $productRepository
    ) {
    }

    public function adminDashboard()
    {
        try {
            $totalUsers = $this->userRepository->count();
            $totalProducts = $this->productRepository->count();

            return BaseResponse::Success(
                'Dashboard admin berhasil diambil',
                new AdminResource([
                    'total_users' => $totalUsers,
                    'total_products' => $totalProducts,
                ]),
                200
            );
        } catch (\Throwable $th) {
            return BaseResponse::Error(
                $th->getMessage(),
                null,
                ExceptionMapper::getStatusCode($th)
            );
        }
    }
}
