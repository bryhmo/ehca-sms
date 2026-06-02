<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Jobs\NotifyAdminsOfLockout;
use App\Models\User;
use App\Services\AuditService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    public function __construct(protected AuditService $audit) {}

    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        // Find the user by email before attempting authentication
        $user = User::where('email', $request->email)->first();

        if ($user) {
            // Check if account is locked
            if ($user->locked_at !== null) {
                return back()->withErrors([
                    'email' => 'Your account has been locked. Please contact the administrator.',
                ])->onlyInput('email');
            }

            // Check if account is inactive
            if (! $user->is_active) {
                return back()->withErrors([
                    'email' => 'Your account has been deactivated. Please contact the administrator.',
                ])->onlyInput('email');
            }
        }

        // Attempt authentication directly (bypassing Breeze's rate limiter for our custom logic)
        $credentials = $request->only('email', 'password');
        $remember    = $request->boolean('remember');

        if (! Auth::attempt($credentials, $remember)) {
            // On failed login attempt, increment failed_login_count
            if ($user) {
                $user->increment('failed_login_count');
                $user->refresh();

                // Lock account on 5th failed attempt
                if ($user->failed_login_count >= 5 && $user->locked_at === null) {
                    $user->update(['locked_at' => now()]);

                    // Dispatch notification to all super_administrators
                    NotifyAdminsOfLockout::dispatch($user, $request->ip());

                    // Write to audit_logs
                    $this->audit->log(
                        'account_locked',
                        $user,
                        [],
                        ['locked_at' => now()->toDateTimeString(), 'failed_login_count' => $user->failed_login_count],
                        $user->id
                    );
                }
            }

            // Also hit the rate limiter for standard throttle protection
            RateLimiter::hit($request->throttleKey());

            throw ValidationException::withMessages([
                'email' => trans('auth.failed'),
            ]);
        }

        // Successful login — clear rate limiter
        RateLimiter::clear($request->throttleKey());

        $authenticatedUser = Auth::user();

        $authenticatedUser->update([
            'failed_login_count' => 0,
            'locked_at'          => null,
            'last_login_at'      => now(),
        ]);

        // Write login event to audit_logs
        $this->audit->log(
            'login',
            $authenticatedUser,
            [],
            ['last_login_at' => now()->toDateTimeString()],
            $authenticatedUser->id
        );

        $request->session()->regenerate();

        return redirect()->intended(route('dashboard', absolute: false));
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $user = Auth::user();

        if ($user) {
            $this->audit->log('logout', $user, [], [], $user->id);
        }

        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
