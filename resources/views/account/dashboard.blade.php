@extends('layouts.store')
@section('title', 'My Account — QuickMan')

@section('content')
    <div class="account-head">
        <div>
            <span class="eyebrow">My account</span>
            <h1>Hello, {{ $user->name }}</h1>
            <p>{{ $user->email }} · {{ $user->phone }}</p>
        </div>
        <div class="account-actions">
            <a href="{{ route('orders.index') }}" class="btn btn-outline btn-sm">All orders</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-danger btn-sm">Sign out</button>
            </form>
        </div>
    </div>

    @if(! $user->hasVerifiedEmail())
        <div class="alert alert-warning" role="alert" style="margin-bottom: 18px;">
            <span style="flex: 1;">
                <strong>Verify your email address.</strong>
                We sent a verification link to {{ $user->email }}. Verify your email to unlock checkout and subscriptions.
            </span>
            <form method="POST" action="{{ route('verification.send') }}">
                @csrf
                <button type="submit" class="btn btn-dark btn-sm">Resend link</button>
            </form>
        </div>
    @endif

    <nav class="account-nav" aria-label="Account sections">
        <a href="#orders">Orders</a>
        <a href="#addresses">Addresses</a>
        <a href="#subscription">Membership</a>
        <a href="#wallet">QuickWallet</a>
        <a href="#wishlist">Saved items</a>
        <a href="#support">Support</a>
        <a href="#profile">Profile</a>
    </nav>

    <div class="account-stats">
        <div class="stat-tile dark">
            <div class="stat-label">QuickWallet balance</div>
            <div class="stat-value">{{ format_egp($user->wallet_balance) }}</div>
            <div class="stat-sub" style="color: rgba(255,255,255,0.72);">Available for checkout</div>
        </div>
        <div class="stat-tile">
            <div class="stat-label">Loyalty points</div>
            <div class="stat-value">{{ number_format($user->loyalty_points) }}</div>
            <div class="stat-sub">Earned from completed orders</div>
        </div>
        <div class="stat-tile">
            <div class="stat-label">Membership</div>
            <div class="stat-value" style="font-size: 20px; margin-top: 10px;">
                @if($currentSubscription?->plan)
                    <span class="badge badge-teal">{{ $currentSubscription->plan->name }}@if($currentSubscription->isCancelled()) · cancelling @endif</span>
                @elseif($user->isActiveQuickPass())
                    <span class="badge badge-teal">QuickPass active · {{ (int) round($user->cashbackRate() * 100) }}% back</span>
                @else
                    <span class="badge badge-slate">Standard · {{ (int) round($user->cashbackRate() * 100) }}% back</span>
                @endif
            </div>
            @if($currentSubscription)
                <div class="stat-sub">Benefits active until {{ $currentSubscription->ends_at?->format('M j, Y') }}</div>
            @endif
        </div>
        <div class="stat-tile">
            <div class="stat-label">Saved addresses</div>
            <div class="stat-value">{{ $addresses->count() }}</div>
            <div class="stat-sub">{{ $wishlist->count() }} saved {{ Str::plural('item', $wishlist->count()) }}</div>
        </div>
    </div>

    <div class="account-grid" id="orders">
        <section class="panel card">
            <div style="display: flex; justify-content: space-between; align-items: center; gap: 10px; margin-bottom: 10px;">
                <h2 class="card-title" style="margin-bottom: 0;">Recent orders</h2>
                <a href="{{ route('orders.index') }}" class="link-arrow">View all <x-icon name="arrow-right" :size="14" /></a>
            </div>

            @forelse($recentOrders as $order)
                <div class="list-row">
                    <div>
                        <a href="{{ route('orders.show', $order) }}" class="list-row-title">{{ $order->order_number }}</a>
                        <div class="list-row-sub">{{ $order->created_at?->format('M j, g:i A') }} · {{ $order->deliveryZone?->name }}</div>
                    </div>
                    <div class="list-row-end">
                        <strong>{{ format_egp($order->total, false) }}</strong>
                        <div><span class="badge badge-{{ $order->status->color() }}">{{ $order->status->label() }}</span></div>
                    </div>
                </div>
            @empty
                <div class="empty-state" style="padding: 30px 10px;">
                    <p style="margin-bottom: 14px;">You have not placed any orders yet.</p>
                    <a href="{{ route('shop.index') }}" class="btn btn-primary btn-sm">Start shopping</a>
                </div>
            @endforelse
        </section>

        <section class="panel card" id="addresses">
            <h2 class="card-title">Delivery addresses</h2>

            @forelse($addresses as $address)
                <div class="address-card">
                    <div>
                        <strong>{{ $address->label }}</strong>
                        @if($address->is_default)
                            <span class="badge badge-teal" style="margin-left: 6px;">Default</span>
                        @endif
                        <p>{{ $address->formatted_address }}</p>
                        @if($address->landmark)
                            <p>Landmark: {{ $address->landmark }}</p>
                        @endif
                    </div>
                    <form method="POST" action="{{ route('account.addresses.destroy', $address) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" aria-label="Remove {{ $address->label }}">Remove</button>
                    </form>
                </div>
            @empty
                <p style="color: var(--qm-muted); font-size: 13px;">No saved addresses yet.</p>
            @endforelse

            <details class="address-form" @if($addresses->isEmpty() || $errors->hasAny(['label', 'street', 'building', 'delivery_zone_id'])) open @endif>
                <summary class="btn btn-outline btn-sm">Add new address</summary>
                <form method="POST" action="{{ route('account.addresses.store') }}" style="margin-top: 12px;">
                    @csrf
                    <div class="inline-grid">
                        <div>
                            <label class="form-label" for="address-label">Label</label>
                            <input id="address-label" type="text" name="label" value="{{ old('label') }}" placeholder="Home, Work" required class="form-control">
                            @error('label')<span class="form-error">{{ $message }}</span>@enderror
                        </div>
                        <div>
                            <label class="form-label" for="address-zone">Delivery area</label>
                            <select id="address-zone" name="delivery_zone_id" required class="form-control">
                                @foreach($zones as $zone)
                                    <option value="{{ $zone->id }}" @selected((int) old('delivery_zone_id') === $zone->id)>{{ $zone->name }} ({{ $zone->city }})</option>
                                @endforeach
                            </select>
                            @error('delivery_zone_id')<span class="form-error">{{ $message }}</span>@enderror
                        </div>
                    </div>

                    <div class="inline-grid">
                        <div>
                            <label class="form-label" for="address-street">Street</label>
                            <input id="address-street" type="text" name="street" value="{{ old('street') }}" required class="form-control">
                            @error('street')<span class="form-error">{{ $message }}</span>@enderror
                        </div>
                        <div>
                            <label class="form-label" for="address-building">Building</label>
                            <input id="address-building" type="text" name="building" value="{{ old('building') }}" required class="form-control">
                            @error('building')<span class="form-error">{{ $message }}</span>@enderror
                        </div>
                    </div>

                    <div class="inline-grid">
                        <div>
                            <label class="form-label" for="address-floor">Floor</label>
                            <input id="address-floor" type="text" name="floor" value="{{ old('floor') }}" class="form-control">
                        </div>
                        <div>
                            <label class="form-label" for="address-apartment">Apartment</label>
                            <input id="address-apartment" type="text" name="apartment" value="{{ old('apartment') }}" class="form-control">
                        </div>
                    </div>

                    <div class="inline-grid">
                        <div>
                            <label class="form-label" for="address-landmark">Landmark</label>
                            <input id="address-landmark" type="text" name="landmark" value="{{ old('landmark') }}" class="form-control">
                        </div>
                        <div>
                            <label class="form-label" for="address-phone">Contact phone</label>
                            <input id="address-phone" type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="form-control">
                            @error('phone')<span class="form-error">{{ $message }}</span>@enderror
                        </div>
                    </div>

                    <label class="checkbox-row">
                        <input type="checkbox" name="is_default" value="1" @checked(old('is_default'))> Set as default address
                    </label>

                    <button type="submit" class="btn btn-primary btn-sm">Save address</button>
                </form>
            </details>
        </section>
    </div>

    <section class="panel card" id="subscription" style="margin-bottom: 18px;">
        <div style="display: flex; justify-content: space-between; align-items: center; gap: 10px; flex-wrap: wrap; margin-bottom: 12px;">
            <div>
                <h2 class="card-title" style="margin-bottom: 2px;">Membership &amp; subscriptions</h2>
                <p style="color: var(--qm-muted); font-size: 13px; margin: 0;">Free delivery and member pricing with QuickPass plans.</p>
            </div>
            <a href="{{ route('subscriptions.index') }}" class="btn btn-outline btn-sm">
                <x-icon name="crown" :size="14" /> Manage plans
            </a>
        </div>

        @if($currentSubscription)
            <div class="subscription-active-panel" style="margin-bottom: 14px;">
                <div>
                    <strong style="font-size: 16px;">{{ $currentSubscription->plan?->name ?? 'QuickPass membership' }}</strong>
                    <p style="margin: 4px 0 0; font-size: 13px; color: var(--qm-muted);">
                        <span class="badge badge-{{ $currentSubscription->isCancelled() ? 'amber' : 'teal' }}">{{ $currentSubscription->isCancelled() ? 'Cancelled — active until period end' : 'Active' }}</span>
                        {{ $currentSubscription->starts_at?->format('M j, Y') }} → {{ $currentSubscription->ends_at?->format('M j, Y') }}
                        @if($currentSubscription->plan?->free_delivery)
                            · Free delivery
                        @endif
                        @if((float) ($currentSubscription->plan?->discount_percent ?? 0) > 0)
                            · {{ rtrim(rtrim(number_format((float) $currentSubscription->plan->discount_percent, 2), '0'), '.') }}% off orders
                        @endif
                    </p>
                </div>
                <div>
                    @if($currentSubscription->status === 'active')
                        <form method="POST" action="{{ route('subscriptions.cancel', $currentSubscription) }}">
                            @csrf
                            <button type="submit" class="btn btn-outline btn-sm">Cancel subscription</button>
                        </form>
                    @endif
                </div>
            </div>
        @else
            <div class="alert alert-info" style="margin-bottom: 14px;">
                <span style="flex: 1;">You are not subscribed to QuickPass in this store yet. Enjoy free delivery and a discount on every order.</span>
                <a href="{{ route('subscriptions.index') }}" class="btn btn-primary btn-sm">See plans</a>
            </div>
        @endif

        @if($subscriptionHistory->isNotEmpty())
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr><th>Plan</th><th>Status</th><th>Started</th><th>Ends</th><th>Paid</th></tr>
                    </thead>
                    <tbody>
                        @foreach($subscriptionHistory as $subscription)
                            <tr>
                                <td><strong>{{ $subscription->plan?->name ?? 'Plan' }}</strong></td>
                                <td><span class="badge badge-{{ $subscription->status === 'active' ? 'teal' : ($subscription->status === 'cancelled' ? 'amber' : 'slate') }}">{{ ucfirst($subscription->status) }}</span></td>
                                <td>{{ $subscription->starts_at?->format('M j, Y') }}</td>
                                <td>{{ $subscription->ends_at?->format('M j, Y') }}</td>
                                <td>{{ format_egp($subscription->price_paid, false) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>

    <div class="account-grid">
        <section class="panel card" id="wallet">
            <h2 class="card-title">QuickWallet ledger</h2>
            @forelse($walletTransactions as $transaction)
                <div class="list-row">
                    <div>
                        <div class="list-row-title">{{ $transaction->description }}</div>
                        <div class="list-row-sub">{{ $transaction->type->label() }} · {{ $transaction->created_at?->format('M j, Y') }}</div>
                    </div>
                    <span class="ledger-amount {{ $transaction->type->isAddition() ? 'credit' : 'debit' }}">
                        {{ $transaction->type->isAddition() ? '+' : '-' }}{{ format_egp($transaction->amount) }}
                    </span>
                </div>
            @empty
                <p style="color: var(--qm-muted); font-size: 13px;">No wallet activity yet.</p>
            @endforelse
        </section>

        <section class="panel card" id="profile">
            <h2 class="card-title">Profile details</h2>
            <form method="POST" action="{{ route('account.profile.update') }}">
                @csrf
                @method('PATCH')
                <div class="form-group">
                    <label class="form-label" for="profile-name">Full name</label>
                    <input id="profile-name" type="text" name="name" value="{{ old('name', $user->name) }}" required class="form-control">
                    @error('name')<span class="form-error">{{ $message }}</span>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label" for="profile-phone">Mobile number</label>
                    <input id="profile-phone" type="text" name="phone" value="{{ old('phone', $user->phone) }}" required class="form-control">
                    @error('phone')<span class="form-error">{{ $message }}</span>@enderror
                </div>
                <div class="form-group">
                    <span class="form-label">Email</span>
                    <div class="form-control" style="background: var(--qm-cream); color: var(--qm-muted);">{{ $user->email }}</div>
                </div>
                <button type="submit" class="btn btn-primary btn-sm">Update profile</button>
            </form>
        </section>
    </div>

    <section class="panel card" id="wishlist" style="margin-bottom: 18px;">
        <div style="display: flex; justify-content: space-between; align-items: center; gap: 10px; margin-bottom: 12px;">
            <h2 class="card-title" style="margin-bottom: 0;">Saved items</h2>
            <span class="result-count">{{ $wishlist->count() }} {{ Str::plural('item', $wishlist->count()) }}</span>
        </div>

        @if($wishlist->isEmpty())
            <p style="color: var(--qm-muted); font-size: 13px;">Tap "Save for later" on any product to keep it here.</p>
        @else
            <div class="wishlist-grid">
                @foreach($wishlist as $product)
                    @php $imageUrl = product_image_url($product->image_path); @endphp
                    <article class="wishlist-item">
                        <a href="{{ route('products.show', $product) }}">
                            @if($imageUrl)
                                <img src="{{ $imageUrl }}" alt="{{ $product->name }}" loading="lazy">
                            @endif
                        </a>
                        <div class="wishlist-item-body">
                            <a href="{{ route('products.show', $product) }}"><strong>{{ $product->name }}</strong></a>
                            <span>{{ format_egp($product->price, false) }}</span>
                            <form method="POST" action="{{ route('account.wishlist.toggle', $product) }}" style="margin-top: 8px;">
                                @csrf
                                <button type="submit" class="btn btn-outline btn-sm">Remove</button>
                            </form>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </section>

    <div class="account-grid">
        <section class="panel card" id="support">
            <h2 class="card-title">Support tickets</h2>

            @forelse($tickets as $ticket)
                <div class="ticket-item">
                    <div style="display: flex; justify-content: space-between; align-items: center; gap: 8px;">
                        <strong>{{ $ticket->subject }}</strong>
                        <span class="badge badge-{{ $ticket->status->color() }}">{{ $ticket->status->label() }}</span>
                    </div>
                    <div class="list-row-sub">{{ $ticket->ticket_number }} · {{ $ticket->messages->count() }} {{ Str::plural('message', $ticket->messages->count()) }} · {{ $ticket->created_at?->diffForHumans() }}</div>
                </div>
            @empty
                <p style="color: var(--qm-muted); font-size: 13px; margin-bottom: 14px;">No support tickets yet.</p>
            @endforelse

            <form method="POST" action="{{ route('account.tickets.store') }}" style="margin-top: 14px; padding-top: 14px; border-top: 1px solid var(--qm-border);">
                @csrf
                <div class="form-group">
                    <label class="form-label" for="ticket-subject">Subject</label>
                    <input id="ticket-subject" type="text" name="subject" value="{{ old('subject') }}" placeholder="How can we help?" required class="form-control">
                    @error('subject')<span class="form-error">{{ $message }}</span>@enderror
                </div>
                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label" for="ticket-category">Category</label>
                        <select id="ticket-category" name="category" class="form-control">
                            <option value="order">Order issue</option>
                            <option value="wallet">QuickWallet</option>
                            <option value="quickpass">QuickPass</option>
                            <option value="coverage">Coverage request</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="ticket-priority">Priority</label>
                        <select id="ticket-priority" name="priority" class="form-control">
                            <option value="normal">Normal</option>
                            <option value="high">High</option>
                            <option value="low">Low</option>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label" for="ticket-body">Message</label>
                    <textarea id="ticket-body" name="body" rows="3" placeholder="Describe the issue and include your order number if relevant." required class="form-control">{{ old('body') }}</textarea>
                    @error('body')<span class="form-error">{{ $message }}</span>@enderror
                </div>
                <button type="submit" class="btn btn-primary btn-sm">Submit ticket</button>
            </form>
        </section>

        <section class="panel card">
            <div style="display: flex; justify-content: space-between; align-items: center; gap: 10px; margin-bottom: 10px;">
                <h2 class="card-title" style="margin-bottom: 0;">Notifications</h2>
                @if($user->unreadNotifications()->exists())
                    <form method="POST" action="{{ route('account.notifications.read') }}">
                        @csrf
                        <button type="submit" class="btn btn-ghost btn-sm">Mark all as read</button>
                    </form>
                @endif
            </div>

            @forelse($notifications as $notification)
                <div class="notification-row">
                    <div>
                        @if($notification->unread())
                            <span class="unread-dot" aria-label="Unread"></span>
                        @endif
                        <strong>{{ $notification->data['title'] ?? 'Update' }}</strong>
                        <div class="list-row-sub">{{ $notification->data['message'] ?? '' }}</div>
                    </div>
                    <div class="list-row-end">
                        <span class="list-row-sub">{{ $notification->created_at?->diffForHumans() }}</span>
                        @if(! empty($notification->data['url']))
                            <div><a href="{{ url($notification->data['url']) }}" class="link-arrow" style="font-size: 12px;">Open</a></div>
                        @endif
                    </div>
                </div>
            @empty
                <p style="color: var(--qm-muted); font-size: 13px;">No notifications yet.</p>
            @endforelse
        </section>
    </div>
@endsection
