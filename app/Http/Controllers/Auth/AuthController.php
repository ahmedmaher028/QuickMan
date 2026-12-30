<?php

namespace App\Http\Controllers\Auth;

use App\Enums\UserRole;
use App\Enums\WalletTransactionType;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Rules\ValidEgyptianPhone;
use App\Services\CartService;
use App\Services\StoreContext;
use App\Services\WalletService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request, CartService $cartService): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()->withErrors([
                'email' => __('flash.auth.login_failed'),
            ])->onlyInput('email');
        }

        $request->session()->regenerate();
        $user = $request->user();

        if (! $user->is_active) {
            Auth::logout();

            return back()->withErrors(['email' => __('flash.auth.account_suspended')]);
        }

        if ($user->isRider() && ! $user->isApprovedRider()) {
            Auth::logout();

            $message = match ($user->rider_status) {
                'rejected' => __('flash.auth.rider_rejected'),
                'suspended' => __('flash.auth.rider_suspended'),
                default => __('flash.auth.rider_pending'),
            };

            return back()->withErrors(['email' => $message])->onlyInput('email');
        }

        $user->update(['last_login_at' => now()]);
        $cartService->mergeGuestCartIntoUser($user);

        $destination = match (true) {
            $user->isAdmin() => route('admin.dashboard'),
            $user->isStoreOwner() => route('partner.dashboard'),
            $user->isRider() => route('rider.dashboard'),
            default => route('home'),
        };

        return redirect()->intended($destination);
    }

    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(Request $request, CartService $cartService, WalletService $wallet): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:190', 'unique:users,email'],
            'phone' => ['required', 'string', new ValidEgyptianPhone],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = User::query()->create([
            'store_id' => app(StoreContext::class)->id(),
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'password' => Hash::make($validated['password']),
            'role' => UserRole::Customer,
            'is_active' => true,
            'last_login_at' => now(),
        ]);

        $bonus = (float) config('quickman.loyalty.welcome_bonus', 50);
        if ($bonus > 0) {
            $wallet->credit(
                user: $user,
                amount: $bonus,
                type: WalletTransactionType::Bonus,
                description: __('flash.wallet.welcome_bonus'),
            );
        }

        Auth::login($user);
        $request->session()->regenerate();
        $cartService->mergeGuestCartIntoUser($user);
        $user->sendEmailVerificationNotification();

        return redirect()->route('verification.notice')
            ->with('success', __('flash.auth.register_welcome', ['name' => $user->name, 'amount' => format_egp($bonus)]));
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', __('flash.auth.logged_out'));
    }
}
