<?php

namespace App\Http\Controllers\Admin;

use App\Actions\Wallet\CreditWalletAction;
use App\Actions\Wallet\DebitWalletAction;
use App\Enums\UserRole;
use App\Enums\WalletTransactionType;
use App\Exceptions\InsufficientWalletBalanceException;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\StoreContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class CustomerController extends Controller
{
    public function index(Request $request): View
    {
        $customers = User::query()
            ->where('store_id', app(StoreContext::class)->id())
            ->where('role', UserRole::Customer->value)
            ->withCount('orders')
            ->withSum('orders as lifetime_spend', 'total')
            ->filter($request->only(['search', 'status']))
            ->latest()
            ->paginate((int) config('quickman.pagination.admin_default', 15))
            ->withQueryString();

        return view('admin.customers.index', compact('customers'));
    }

    public function show(User $customer): View
    {
        $this->ensureCustomerBelongsToCurrentStore($customer);
        $customer->load(['addresses.deliveryZone', 'orders.deliveryZone', 'walletTransactions', 'supportTickets']);

        return view('admin.customers.show', compact('customer'));
    }

    public function toggleActive(User $customer): RedirectResponse
    {
        $this->ensureCustomerBelongsToCurrentStore($customer);
        $customer->update(['is_active' => ! $customer->is_active]);

        return back()->with('success', "{$customer->name} is now ".($customer->is_active ? 'active' : 'suspended').'.');
    }

    public function toggleQuickPass(User $customer): RedirectResponse
    {
        $this->ensureCustomerBelongsToCurrentStore($customer);
        $enable = ! $customer->is_quickpass_member;
        $customer->update([
            'is_quickpass_member' => $enable,
            'quickpass_expires_at' => $enable ? now()->addYear() : null,
        ]);

        return back()->with('success', 'QuickPass membership '.($enable ? 'activated' : 'revoked')." for {$customer->name}.");
    }

    public function adjustWallet(Request $request, User $customer, CreditWalletAction $credit, DebitWalletAction $debit): RedirectResponse
    {
        Gate::authorize('adjust-wallet');
        $this->ensureCustomerBelongsToCurrentStore($customer);

        $validated = $request->validate([
            'direction' => ['required', 'in:credit,debit'],
            'amount' => ['required', 'numeric', 'min:1', 'max:10000'],
            'description' => ['required', 'string', 'max:180'],
        ]);

        try {
            if ($validated['direction'] === 'credit') {
                $credit->execute($customer, (float) $validated['amount'], WalletTransactionType::Credit, $validated['description']);
            } else {
                $debit->execute($customer, (float) $validated['amount'], $validated['description']);
            }
        } catch (InsufficientWalletBalanceException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'QuickWallet balance updated for '.$customer->name.'.');
    }

    private function ensureCustomerBelongsToCurrentStore(User $customer): void
    {
        abort_unless((int) $customer->store_id === app(StoreContext::class)->id(), 404);
    }
}
