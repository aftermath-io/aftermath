<?php

declare(strict_types=1);

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TenantInvitationController extends Controller
{
    public function index(): View
    {
        return view('tenant.users.index', [
            'users' => User::query()->latest()->paginate(),
        ]);
    }

    public function create(): View
    {
        return view('tenant.users.invite');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:255', Rule::unique(User::class)],
        ]);

        User::query()->create([
            ...$validated,
            'password' => Str::password(),
        ]);

        $status = Password::sendResetLink([
            'email' => $validated['email'],
        ]);

        if ($status === Password::RESET_LINK_SENT) {
            return to_route('tenant.users.index')
                ->with('status', 'Invitation sent.');
        }

        return back()
            ->withInput($request->only('name', 'email'))
            ->withErrors(['email' => __($status)]);
    }
}
