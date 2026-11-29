<?php

namespace App\Services\Auth;

use App\Models\User;
use App\Enums\StatusEnum;
use App\Enums\OtpPurposeEnum;
use Illuminate\Support\Facades\DB;
use App\Exceptions\CustomException;
use Illuminate\Support\Facades\Hash;
use App\Helpers\Setting\SettingHelper;
use Illuminate\Support\Facades\RateLimiter;

class AuthService
{
    public function __construct
    (
        private User $model,
        private TokenService $tokenService,
        private LoginHistoryService $loginHistoryService,
        private OtpService $otpService
    ) {}

    public function login($request)
    {
        $login = strtolower(trim($request->login));

        $key = $login . '|' . $request->ip();

        if (RateLimiter::tooManyAttempts($key, 5)) {

            $this->loginHistoryService->rateLimited($request->login,$request);

            $seconds = RateLimiter::availableIn($key);

            throw new CustomException(
                "Too many login attempts. Please try again after {$seconds} seconds.",
                429
            );
        }

        $user = $this->model
        ->newQuery()
        ->with('roles.permissions')
        ->withTrashed()
        ->where(function ($query) use ($login) {
            $query->where('phone_number', $login)
                ->orWhere('email', $login);
        })
        ->first();

        if (!$user) {

            RateLimiter::hit($key, 300);

            $this->loginHistoryService->userNotFound($request->login,$request);

            throw new CustomException('Phone number or password is incorrect.');
        }

        if (!Hash::check($request->password, $user->password)) {

            RateLimiter::hit($key, 300);

            $this->loginHistoryService->wrongPassword($user,$request);

            throw new CustomException('Phone number or password is incorrect.');
        }

        if ($user->trashed()) {

            $this->loginHistoryService->deletedAccount($user,$request);

            throw new CustomException('Your account has been deleted.',403);
        }

        if ($user->status !== StatusEnum::ACTIVE->value) {

            $this->loginHistoryService->inactiveAccount($user,$request);

            throw new CustomException('Your account has been disabled.',403);
        }

        $excludedRoleIds = [1, 2, 3];

        $requiresOtp = SettingHelper::setting('login_otp_enabled', false) && $user->roles->pluck('id')->intersect($excludedRoleIds)->isEmpty();

        if ($requiresOtp) {

            $this->otpService->send(user: $user,purpose: OtpPurposeEnum::LOGIN,request: $request);

            return [
                'otp_required' => true,
                'phone_number' => $user->phone_number,
                'message' => 'OTP has been sent successfully.',
            ];
        }

        $user = $this->completeLogin($user, $request, $key);

        return [
            'otp_required' => false,
            'user' => $user,
        ];
    }

    private function completeLogin(User $user, $request, string $key): User
    {
        RateLimiter::clear($key);

        $user->update([
            'last_login_at' => now(),
        ]);

        $user->access_token = $this->tokenService->create($user);

        $this->loginHistoryService->success($user, $request);

        $user->load('roles.permissions');

        return $user;
    }

    public function update($request, $id)
    {
        return DB::transaction(function () use ($request, $id) {
            $user = $this->model::find($id);

            if(!$user){
                throw new CustomException("User not found");
            }

            $user->password = Hash::make($request->password);
            $user->save();

            return $user;
        });
    }

    public function verifyOtp($request): User
    {
        $user = $this->model->with('roles.permissions')->where('phone_number', $request->phone_number)->firstOrFail();

        $this->otpService->verify(user: $user,purpose: OtpPurposeEnum::from($request->purpose),otp: $request->otp);

        $key = strtolower($request->phone_number) . '|' . $request->ip();

        return $this->completeLogin($user,$request,$key);
    }

    public function me(): User
    {
        return auth()->user()->load(['roles.permissions']);
    }

    public function resendOtp($request): void
    {
        $user = $this->model->where('phone_number', $request->phone_number)->firstOrFail();

        $this->otpService->send(user: $user,purpose: OtpPurposeEnum::from($request->purpose),request: $request);
    }

    public function forgotPassword($request): void
    {
        $user = $this->model->where('phone_number', $request->phone_number)->firstOrFail();

        if ($user->trashed()) {
            throw new CustomException('Your account has been deleted.',403);
        }

        if ($user->status !== StatusEnum::ACTIVE->value) {
            throw new CustomException('Your account has been disabled.',403);
        }

        $this->otpService->send(user: $user,purpose: OtpPurposeEnum::FORGOT_PASSWORD,request: $request);
    }

    public function resetPassword($request): void
    {
        $user = $this->model->where('phone_number', $request->phone_number)->first();

        if (! $user) {
            throw new CustomException('User not found.', 404);
        }

        $this->otpService->verify(user: $user, purpose: OtpPurposeEnum::FORGOT_PASSWORD, otp: $request->otp);

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        $user->tokens()->delete();
    }

    public function logout($request): void
    {
        $user = $request->user();

        $user->update([
            'last_logout_at' => now(),
        ]);

        $this->loginHistoryService->logout($user);

        $user->currentAccessToken()?->delete();
    }

    public function logoutAllDevices($request): void
    {
        $user = $request->user();

        $user->update([
            'last_logout_at' => now(),
        ]);

        $this->loginHistoryService->logoutAllDevices($user,$request);

        $user->tokens()->delete();
    }
}
