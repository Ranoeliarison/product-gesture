<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Services\AuthService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function __construct(
        private readonly AuthService $authService,
    ) {}

    public function showLogin(): View|RedirectResponse
    {
        if (Auth::guard('client')->check()) {
            return redirect()->route('client.dashboard');
        } else if (Auth::guard('admin')->check()) {
            return redirect()->route('admin.dashboard');
        }


        return view('auth.login');
    }

    public function login(LoginRequest $request): RedirectResponse
    {
        $type = $this->authService->checkTypeByEmail($request->post('email'))->type;
        if ($type === 'admin') {
            if (! $this->authService->loginAdmin($request->only('email', 'password'), $request->boolean('remember'))) {
                return back()->withErrors(['email' => __('auth.failed')])->onlyInput('email');
            }

            $request->session()->regenerate();

            return redirect()->route('admin.dashboard');
        }

        if (! $this->authService->loginClient($request->only('email', 'password'), $request->boolean('remember'))) {
            return back()->withErrors(['email' => __('auth.failed')])->onlyInput('email');
        }

        $request->session()->regenerate();

        return redirect()->route('client.dashboard');
    }

    public function showRegister(): View|RedirectResponse
    {
        if (Auth::guard('client')->check()) {
            return redirect()->route('client.dashboard');
        }

        return view('client.auth.register');
    }

    public function register(RegisterRequest $request): RedirectResponse
    {
        $user = $this->authService->registerClient($request->validated());
        Auth::guard('client')->login($user);

        return redirect()->route('client.dashboard');
    }

    public function logout(): RedirectResponse
    {
        if (auth()->guard('admin')->check()) {
            $this->authService->logoutAdmin();
        } else {
            $this->authService->logoutClient();
        }

        return redirect()->route('login');
    }
}
