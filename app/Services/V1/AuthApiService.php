<?php
namespace App\Services\V1;

use App\Models\v1\User;
use App\Mail\WelcomeMail;
use App\Events\UserRegistered;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use App\Interfaces\V1\AuthRepositoryInterface;

class AuthApiService
{
    protected AuthRepositoryInterface $authRepository;

    public function __construct(AuthRepositoryInterface $authRepository)
    {
        $this->authRepository = $authRepository;
    }

    // Register
    public function register(array $data): array
    {
        $data['password'] = Hash::make($data['password']);
        $user = $this->authRepository->createUser($data);
        // Mail::to($user->email)->send(new WelcomeMail($user));
        UserRegistered::dispatch($user);
        $token = $user->createToken('auth_token')->plainTextToken;
        $user->assignRole('user');
        return [$user, $token];
    }

    // Login
    public function login(array $array): array
    {
        $user = $this->authRepository->findByEmail($array['email']);
        $token = $user->createToken('auth_token', ['*'], now()->addDay())->plainTextToken;

        return [$user, $token];
    }

    // Logout
    public function logout(User $user): void
    {
        $user->currentAccessToken()->delete();
    }
}
