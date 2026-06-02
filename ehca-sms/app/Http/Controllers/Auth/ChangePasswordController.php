<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\ChangePasswordRequest;
use App\Services\AuditService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class ChangePasswordController extends Controller
{
    public function __construct(protected AuditService $audit) {}

    /**
     * Show the change password form.
     */
    public function show(): View
    {
        return view('auth.change-password');
    }

    /**
     * Update the authenticated user's password.
     */
    public function update(ChangePasswordRequest $request): RedirectResponse
    {
        $user = $request->user();

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        $this->audit->log(
            'password_changed',
            $user,
            [],
            ['changed_at' => now()->toDateTimeString()],
            $user->id
        );

        return redirect()->route('profile.edit')
            ->with('status', 'password-updated');
    }
}
