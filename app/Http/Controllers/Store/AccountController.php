<?php

namespace App\Http\Controllers\Store;

use App\Enums\SupportTicketStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Store\AddressRequest;
use App\Models\Address;
use App\Models\DeliveryZone;
use App\Models\Product;
use App\Models\SupportTicket;
use App\Models\TicketMessage;
use App\Models\Wishlist;
use App\Rules\ValidEgyptianPhone;
use App\Services\StoreContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AccountController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $recentOrders = $user->orders()->with('deliveryZone')->limit(4)->get();
        $addresses = $user->addresses()->with('deliveryZone')->get();
        $zones = DeliveryZone::query()->active()->orderBy('city')->get();
        $walletTransactions = $user->walletTransactions()->limit(10)->get();
        $wishlist = $user->wishlistProducts()->with('category')->get();
        $tickets = $user->supportTickets()->with('messages')->latest()->limit(6)->get();
        $notifications = $user->notifications()->latest()->limit(8)->get();
        $storeId = app(StoreContext::class)->id();
        $currentSubscription = $user->activeSubscription($storeId);
        $subscriptionHistory = $user->subscriptions()
            ->where('store_id', $storeId)
            ->with('plan')
            ->latest()
            ->limit(6)
            ->get();

        return view('account.dashboard', compact(
            'user',
            'recentOrders',
            'addresses',
            'zones',
            'walletTransactions',
            'wishlist',
            'tickets',
            'notifications',
            'currentSubscription',
            'subscriptionHistory',
        ));
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', new ValidEgyptianPhone],
        ]);

        $request->user()->update($validated);

        return back()->with('success', __('flash.account.profile_updated'));
    }

    public function storeAddress(AddressRequest $request): RedirectResponse
    {
        $user = $request->user();
        $data = $request->validated();
        $makeDefault = $request->boolean('is_default') || ! $user->addresses()->exists();

        DB::transaction(function () use ($user, $data, $makeDefault): void {
            if ($makeDefault) {
                $user->addresses()->update(['is_default' => false]);
            }

            $user->addresses()->create([...$data, 'is_default' => $makeDefault]);
        });

        return back()->with('success', __('flash.account.address_saved'));
    }

    public function destroyAddress(Address $address): RedirectResponse
    {
        Gate::authorize('delete', $address);
        $address->delete();

        return back()->with('success', __('flash.account.address_removed'));
    }

    public function toggleWishlist(Request $request, Product $product): RedirectResponse
    {
        $existing = Wishlist::query()
            ->where('user_id', $request->user()->id)
            ->where('product_id', $product->id)
            ->first();

        if ($existing) {
            $existing->delete();

            return back()->with('success', __('flash.account.wishlist_removed', ['name' => $product->displayName()]));
        }

        Wishlist::query()->create(['user_id' => $request->user()->id, 'product_id' => $product->id]);

        return back()->with('success', __('flash.account.wishlist_saved', ['name' => $product->displayName()]));
    }

    public function storeTicket(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'subject' => ['required', 'string', 'max:180'],
            'category' => ['required', 'in:order,wallet,quickpass,coverage,other'],
            'priority' => ['required', 'in:low,normal,high'],
            'body' => ['required', 'string', 'min:10', 'max:1500'],
        ]);

        $ticket = SupportTicket::query()->create([
            'ticket_number' => 'TKT-'.now()->format('ym').'-'.strtoupper(Str::random(4)),
            'user_id' => $request->user()->id,
            'subject' => $validated['subject'],
            'category' => $validated['category'],
            'priority' => $validated['priority'],
            'status' => SupportTicketStatus::Open,
        ]);

        TicketMessage::query()->create([
            'support_ticket_id' => $ticket->id,
            'user_id' => $request->user()->id,
            'body' => $validated['body'],
            'is_staff_reply' => false,
        ]);

        return back()->with('success', __('flash.account.ticket_submitted', ['ticket' => $ticket->ticket_number]));
    }

    public function markNotificationsRead(Request $request): RedirectResponse
    {
        $request->user()->unreadNotifications->markAsRead();

        return back()->with('success', __('flash.account.notifications_read'));
    }
}
