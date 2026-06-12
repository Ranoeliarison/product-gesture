<?php

namespace App\Services;

use App\Models\User;
use App\Repositories\Contracts\UserRepositoryInterface;
use Illuminate\Support\Facades\Auth;

class AuthService
{
    public function __construct(
        private readonly UserRepositoryInterface $users,
    ) {}

    public function loginAdmin(array $credentials, bool $remember = false): bool
    {
        return Auth::guard('admin')->attempt([
            'email'    => $credentials['email'],
            'password' => $credentials['password'],
            'type'     => 'admin',
        ], $remember);
    }

    public function checkTypeByEmail(string $email): ?User
    {
        return $this->users->findByEmail($email);
    }

    public function loginClient(array $credentials, bool $remember = false): bool
    {
        return Auth::guard('client')->attempt([
            'email'    => $credentials['email'],
            'password' => $credentials['password'],
            'type'     => 'client',
        ], $remember);
    }

    public function logoutAdmin(): void
    {
        Auth::guard('admin')->logout();
        session()->invalidate();
        session()->regenerateToken();
    }

    public function logoutClient(): void
    {
        Auth::guard('client')->logout();
        session()->invalidate();
        session()->regenerateToken();
    }

    public function registerClient(array $data): User
    {
        return $this->users->create([
            'name'      => $data['name'],
            'firstname' => $data['firstname'] ?? null,
            'email'     => $data['email'],
            'password'  => $data['password'],
            'adress'    => $data['adress'] ?? null,
            'phone'     => $data['phone'] ?? null,
            'type'      => 'client',
        ]);
    }
}
