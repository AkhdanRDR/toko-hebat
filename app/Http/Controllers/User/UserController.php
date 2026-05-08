<?php

namespace App\Http\Controllers\User;

use App\Contracts\Interfaces\User\UserInterface;
use App\Helpers\BaseResponse;
use App\Helpers\ExceptionMapper;
use App\Http\Controllers\Controller;
use App\Http\Handlers\User\UserHandler;
use App\Http\Resources\User\UserResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\User\UserRequest;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class UserController extends Controller
{
    public function __construct(
        private UserInterface $userRepository,
        private UserHandler $userHandler
    ) {
    }

    public function index(Request $request)
    {
        $perPage = $request->per_page ?? 10;
        $page = $request->page ?? 1;
        $filters = $request->only(['search', 'email', 'role']);
        try {
            $users = $this->userRepository->paginate($perPage, $page, $filters);

            return BaseResponse::Paginate(
                'Users berhasil diambil',
                UserResource::collection($users),
                200,
                $users
            );
        } catch (\Throwable $th) {
            return BaseResponse::Error(
                $th->getMessage(),
                null,
                ExceptionMapper::getStatusCode($th)
            );
        }
    }

    public function store(UserRequest $request)
    {
        DB::beginTransaction();
        try {
            $user = $this->userHandler->store($request->validated());

            DB::commit();
            return BaseResponse::Success(
                'User berhasil dibuat',
                UserResource::make($user),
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

    public function update(string $id, UserRequest $request)
    {
        DB::beginTransaction();
        try {
            $user = $this->userRepository->update($id, $request->validated());

            DB::commit();
            return BaseResponse::Success(
                'User berhasil diperbarui',
                UserResource::make($user),
                200
            );
        } catch (ModelNotFoundException $e) {
            DB::rollBack();
            return BaseResponse::Error(
                'User tidak ditemukan',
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
            $user = $this->userRepository->show($id);

            return BaseResponse::Success(
                'User berhasil diambil',
                UserResource::make($user),
                200
            );
        } catch (ModelNotFoundException $e) {
            return BaseResponse::Error(
                'User tidak ditemukan',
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
            $this->userRepository->delete($id);

            DB::commit();
            return BaseResponse::Success(
                'User berhasil dihapus',
                null,
                200
            );
        } catch (ModelNotFoundException $e) {
            DB::rollBack();
            return BaseResponse::Error(
                'User tidak ditemukan',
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
            $user = $this->userRepository->restore($id);

            DB::commit();
            return BaseResponse::Success(
                'User berhasil dipulihkan',
                UserResource::make($user),
                200
            );
        } catch (ModelNotFoundException $e) {
            DB::rollBack();
            return BaseResponse::Error(
                'User tidak ditemukan',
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

    public function memberList(Request $request)
    {
        $perPage = $request->per_page ?? 10;
        $page = $request->page ?? 1;
        $filters = array_merge($request->only(['search', 'email']), ['role' => 'member']);
        try {
            $users = $this->userRepository->paginate($perPage, $page, $filters);

            return BaseResponse::Paginate(
                'Members berhasil diambil',
                UserResource::collection($users),
                200,
                $users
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
