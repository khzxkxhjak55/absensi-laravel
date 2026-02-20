<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('welcome');
    }

    /**
     * Display the login view for specific role.
     */
    public function createForRole(string $role): View
    {
        $validRoles = ['siswa', 'guru', 'admin'];
        if (!in_array($role, $validRoles)) {
            abort(404);
        }

        $titles = [
            'siswa' => 'Login Siswa',
            'guru' => 'Login Guru',
            'admin' => 'Login Administrator'
        ];

        return view('auth.login', [
            'role' => $role,
            'title' => $titles[$role]
        ]);
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        // Check if user has the correct role for this login route
        // We assume the route is /login/{role} so we can get role from route
        // But since we are using the same store method, we need to pass role as hidden input
        // OR we can check if the route has a parameter
        
        $user = Auth::user();
        $targetRole = $request->input('role');

        if ($targetRole && strtolower($user->role) !== strtolower($targetRole)) {
            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login.role', ['role' => $targetRole])->with('error', "Akun ini tidak memiliki akses " . ucfirst($targetRole) . ".");
        }

        return redirect()->intended(RouteServiceProvider::HOME);
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
