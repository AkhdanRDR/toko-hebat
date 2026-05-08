<?php

namespace App\Http\Controllers\Auth;

use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Requests\Auth\XLoginRequest;
use App\Http\Handlers\Auth\XAuthHandler;
use App\Http\Controllers\Controller;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\DB;
use App\Helpers\ExceptionMapper;
use App\Helpers\BaseResponse;
use Illuminate\Http\Request;

class XAuthController extends Controller
{
    public function __construct(
        private XAuthHandler $authHandler
    ) {
    }

    public function register(RegisterRequest $request)
    {
        DB::beginTransaction();
        try {
            $user = $this->authHandler->register($request->validated());

            DB::commit();
            return BaseResponse::Success(
                'User berhasil didaftarkan',
                $user,
                200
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

    public function login(XLoginRequest $request)
    {
        try {
            $user = $this->authHandler->login($request->validated());

            return BaseResponse::Success(
                'User berhasil login',
                $user,
                200
            );
        } catch (ModelNotFoundException $e) {
            return BaseResponse::Error(
                'Email tidak ditemukan',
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

    public function logout(Request $request)
    {
        try {
            $user = $request->user();

            if ($user)
                $user->currentAccessToken()->delete();

            return BaseResponse::Success(
                'User berhasil logout',
                null,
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
