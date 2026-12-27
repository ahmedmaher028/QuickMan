<?php

namespace App\Http\Controllers\Store;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\DeliveryZone;
use App\Models\Governorate;
use App\Models\Store;
use App\Models\User;
use App\Rules\ValidEgyptianPhone;
use App\Services\StoreContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class JoinController extends Controller
{
    public function store(): View
    {
        $governorates = Governorate::query()->where('is_active', true)->orderBy('name')->with('cities')->get();

        return view('store.join-store', compact('governorates'));
    }

    public function storeSubmit(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'store_name' => ['required', 'string', 'max:120', Rule::unique('stores', 'name')],
            'store_type' => ['required', Rule::in(['store', 'restaurant', 'bakery', 'grocery', 'pharmacy'])],
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:190', Rule::unique('users', 'email')],
            'phone' => ['required', 'string', new ValidEgyptianPhone],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'governorate_id' => ['nullable', 'integer', Rule::exists('governorates', 'id')],
            'city' => ['required', 'string', 'max:80'],
            'address' => ['required', 'string', 'max:190'],
            'tagline' => ['nullable', 'string', 'max:220'],
            'description' => ['nullable', 'string', 'max:1500'],
            'business_license' => ['nullable', 'string', 'max:190'],
        ]);

        $defaultStoreId = app(StoreContext::class)->id();

        $owner = DB::transaction(function () use ($validated): User {
            $store = Store::query()->create([
                'name' => $validated['store_name'],
                'type' => $validated['store_type'],
                'status' => 'pending',
                'applicant_name' => $validated['name'],
                'applicant_phone' => $validated['phone'],
                'applicant_email' => $validated['email'],
                'business_license' => $validated['business_license'] ?? null,
                'tagline' => $validated['tagline'] ?? null,
                'description' => $validated['description'] ?? null,
                'email' => $validated['email'],
                'phone' => $validated['phone'],
                'address' => $validated['address'],
                'city' => $validated['city'],
                'currency' => 'EGP',
                'timezone' => 'Africa/Cairo',
                'primary_color' => '#1F6F50',
                'is_active' => false,
                'is_default' => false,
                'delivery_areas' => array_filter([
                    'governorate_id' => $validated['governorate_id'] ?? null,
                    'city' => $validated['city'],
                ]),
            ]);

            $owner = User::query()->create([
                'store_id' => $store->id,
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'],
                'password' => Hash::make($validated['password']),
                'role' => UserRole::StoreOwner,
                'is_active' => true,
                'last_login_at' => now(),
            ]);

            // Keep the default storefront context in mind for any later associations.
            $store->update(['owner_id' => $owner->id]);

            return $owner;
        });

        Auth::login($owner);
        $request->session()->regenerate();
        $owner->sendEmailVerificationNotification();

        return redirect()->route('partner.dashboard')
            ->with('success', 'Your store application is in! Our marketplace team will review it shortly.');
    }

    public function rider(): View
    {
        $zones = DeliveryZone::query()->active()->orderBy('city')->orderBy('name')->get();
        $governorates = Governorate::query()->where('is_active', true)->orderBy('name')->with('cities')->get();

        return view('store.join-rider', compact('zones', 'governorates'));
    }

    public function riderSubmit(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:190', Rule::unique('users', 'email')],
            'phone' => ['required', 'string', new ValidEgyptianPhone],
            'vehicle_type' => ['required', Rule::in(['motorcycle', 'scooter', 'bicycle', 'car'])],
            'vehicle_plate' => ['required', 'string', 'max:40'],
            'city' => ['nullable', 'string', 'max:80'],
            'notes' => ['nullable', 'string', 'max:600'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $notes = trim(implode(' · ', array_filter([
            filled($validated['city'] ?? null) ? 'Preferred area: '.$validated['city'] : null,
            $validated['notes'] ?? null,
        ])));

        $rider = User::query()->create([
            'store_id' => app(StoreContext::class)->id(),
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'password' => Hash::make($validated['password']),
            'role' => UserRole::Rider,
            'rider_status' => 'pending',
            'vehicle_type' => $validated['vehicle_type'],
            'vehicle_plate' => $validated['vehicle_plate'],
            'rider_notes' => $notes !== '' ? $notes : null,
            'is_active' => true,
        ]);

        $rider->sendEmailVerificationNotification();

        return redirect()->route('join.rider')
            ->with('success', 'Your rider application was submitted. Our operations team will review it and activate your account.');
    }
}
