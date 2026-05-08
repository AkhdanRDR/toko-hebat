<?php

namespace App\Http\Controllers\Product;

use App\Contracts\Interfaces\Product\ProductInterface;
use App\Helpers\BaseResponse;
use App\Helpers\ExceptionMapper;
use App\Http\Controllers\Controller;
use App\Http\Resources\Product\ProductResource;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\Product\ProductRequest;

class ProductController extends Controller
{
    public function __construct(private ProductInterface $productRepository)
    {
    }

    public function index(Request $request)
    {
        $perPage = $request->per_page ?? 10;
        $page = $request->page ?? 1;
        $filters = $request->only(['search', 'email', 'role']);
        try {
            $products = $this->productRepository->paginate($perPage, $page, $filters);

            return BaseResponse::Paginate(
                'Products berhasil diambil',
                ProductResource::collection($products),
                200,
                $products
            );
        } catch (\Throwable $th) {
            return BaseResponse::Error(
                $th->getMessage(),
                null,
                ExceptionMapper::getStatusCode($th)
            );
        }
    }

    public function store(ProductRequest $request)
    {
        DB::beginTransaction();
        try {
            $product = $this->productRepository->store($request->validated());

            DB::commit();
            return BaseResponse::Success(
                'Product berhasil dibuat',
                ProductResource::make($product),
                201
            );
        } catch (\Throwable $th) {
            DB::rollBack();
            return BaseResponse::Error(
                $th->getMessage(),
                null,
                ExceptionMapper::getStatusCode($th)
            );
        }
    }

    public function update(string $id, ProductRequest $request)
    {
        DB::beginTransaction();
        try {
            $product = $this->productRepository->update($id, $request->validated());

            DB::commit();
            return BaseResponse::Success(
                'Product berhasil diperbarui',
                ProductResource::make($product),
                200
            );
        } catch (ModelNotFoundException $e) {
            DB::rollBack();
            return BaseResponse::Error(
                'Product tidak ditemukan',
                null,
                404
            );
        } catch (\Throwable $th) {
            DB::rollBack();
            return BaseResponse::Error(
                $th->getMessage(),
                null,
                ExceptionMapper::getStatusCode($th)
            );
        }
    }

    public function show(string $id)
    {
        try {
            $product = $this->productRepository->show($id);

            return BaseResponse::Success(
                'Product berhasil diambil',
                ProductResource::make($product),
                200
            );
        } catch (ModelNotFoundException $e) {
            return BaseResponse::Error(
                'Product tidak ditemukan',
                null,
                404
            );
        } catch (\Throwable $th) {
            return BaseResponse::Error(
                $th->getMessage(),
                null,
                ExceptionMapper::getStatusCode($th)
            );
        }
    }

    public function destroy(string $id)
    {
        DB::beginTransaction();
        try {
            $this->productRepository->delete($id);

            DB::commit();
            return BaseResponse::Success(
                'Product berhasil dihapus',
                null,
                200
            );
        } catch (ModelNotFoundException $e) {
            DB::rollBack();
            return BaseResponse::Error(
                'Product tidak ditemukan',
                null,
                404
            );
        } catch (\Throwable $th) {
            DB::rollBack();
            return BaseResponse::Error(
                $th->getMessage(),
                null,
                ExceptionMapper::getStatusCode($th)
            );
        }
    }

    public function restore(string $id)
    {
        DB::beginTransaction();
        try {
            $product = $this->productRepository->restore($id);

            DB::commit();
            return BaseResponse::Success(
                'Product berhasil dipulihkan',
                ProductResource::make($product),
                200
            );
        } catch (ModelNotFoundException $e) {
            DB::rollBack();
            return BaseResponse::Error(
                'Product tidak ditemukan',
                null,
                404
            );
        } catch (\Throwable $th) {
            DB::rollBack();
            return BaseResponse::Error(
                $th->getMessage(),
                null,
                ExceptionMapper::getStatusCode($th)
            );
        }
    }
}
