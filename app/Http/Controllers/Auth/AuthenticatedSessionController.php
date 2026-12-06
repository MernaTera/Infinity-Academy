<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{

    public function create(): View
    {
        return view('auth.login');
    }

    public function store(LoginRequest $request): RedirectResponse
    {
        $credentials = $request->only('email', 'password');

        $user = \App\Models\Auth\User::where('email', $credentials['email'])->first();

        if (!$user) {
            return back()
                ->withErrors(['email' => 'No account found with this email address.'])
                ->withInput($request->only('email'));
        }

        if (!$user->is_active) {
            return back()
                ->withErrors(['email' => 'Your account has been deactivated. Please contact your administrator.'])
                ->withInput($request->only('email'));
        }

        if ($user->branchIsInactive()) {
            return back()
                ->withErrors(['email' => 'Your branch is currently inactive. Please contact your administrator.'])
                ->withInput($request->only('email'));
        }

        if ($user->isLocked()) {
            $remaining = $user->lockMinutesLeft();
            return back()
                ->withErrors(['email' => "Account temporarily locked. Try again in {$remaining} minute(s)."])
                ->withInput($request->only('email'));
        }

        $request->session()->invalidate();
        $request->session()->regenerateToken();
        if (!Auth::attempt($credentials, $request->boolean('remember'))) {
            $user->recordFailedLogin();

            $attemptsLeft = \App\Models\Auth\User::MAX_LOGIN_ATTEMPTS - $user->fresh()->failed_attempts;

            if ($attemptsLeft <= 0) {
                return back()
                    ->withErrors(['email' => 'Too many failed attempts. Account locked for ' . \App\Models\Auth\User::LOCK_MINUTES . ' minutes.'])
                    ->withInput($request->only('email'));
            }

            return back()
                ->withErrors(['password' => "Incorrect password. {$attemptsLeft} attempt(s) remaining."])
                ->withInput($request->only('email'));
        }

        $request->session()->regenerate();

        $user->update([
            'failed_attempts' => 0,
            'locked_until'    => null,
            'last_login_at'   => now(),
        ]);
        return match(true) {
            $user->isAdmin()                     => redirect('/admin/dashboard'),
            $user->isCS(), $user->isCsLeader()   => redirect('/dashboard'),
            $user->isSC()                        => redirect('/student-care/dashboard'),
            $user->isTeacher()                   => redirect('/teacher/dashboard'),
            default                              => abort(403),
        };
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}