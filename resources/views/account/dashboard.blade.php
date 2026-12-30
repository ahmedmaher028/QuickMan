@extends('layouts.store')
@section('title', __('account/dashboard.title'))

@section('content')
    <div class="account-head">
        <div>
            <span class="eyebrow">{{ __('account/dashboard.eyebrow') }}</span>
            <h1>{{ __('account/dashboard.greeting', ['name' => $user->name]) }}</h1>
            <p>{{ $user->email }} · {{ $user->phone }}</p>
        </div>
        <div class="account-actions">
            <a href="{{ route('orders.index') }}" class="btn btn-outline btn-sm">{{ __('account/dashboard.all_orders') }}</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-danger btn-sm">{{ __('account/dashboard.sign_out') }}</button>
            </form>
        </div>
    </div>

    @if(! $user->hasVerifiedEmail())
        <div class="alert alert-warning" role="alert" style="margin-bottom: 18px;">
            <span style="flex: 1;">
                <strong>{{ __('account/dashboard.verify_title') }}</strong>
                {{ __('account/dashboard.verify_body', ['email' => $user->email]) }}
            </span>
            <form method="POST" action="{{ route('verification.send') }}">
                @csrf
                <button type="submit" class="btn btn-dark btn-sm">{{ __('account/dashboard.resend_link') }}</button>
            </form>
        </div>
    @endif

    <nav class="account-nav" aria-label="{{ __('account/dashboard.nav_aria') }}">
        <a href="#orders">{{ __('account/dashboard.nav_orders') }}</a>
        <a href="#addresses">{{ __('account/dashboard.nav_addresses') }}</a>
        <a href="#subscription">{{ __('account/dashboard.nav_membership') }}</a>
        <a href="#wallet">{{ __('account/dashboard.nav_wallet') }}</a>
        <a href="#wishlist">{{ __('account/dashboard.nav_wishlist') }}</a>
        <a href="#support">{{ __('account/dashboard.nav_support') }}</a>
        <a href="#profile">{{ __('account/dashboard.nav_profile') }}</a>
    </nav>

    <div class="account-stats">
        <div class="stat-tile dark">
            <div class="stat-label">{{ __('account/dashboard.wallet_balance') }}</div>
            <div class="stat-value">{{ format_egp($user->wallet_balance) }}</div>
            <div class="stat-sub" style="color: rgba(255,255,255,0.72);">{{ __('account/dashboard.wallet_available') }}</div>
        </div>
        <div class="stat-tile">
            <div class="stat-label">{{ __('account/dashboard.loyalty_points') }}</div>
            <div class="stat-value">{{ number_format($user->loyalty_points) }}</div>
            <div class="stat-sub">{{ __('account/dashboard.loyalty_note') }}</div>
        </div>
        <div class="stat-tile">
            <div class="stat-label">{{ __('account/dashboard.membership') }}</div>
            <div class="stat-value" style="font-size: 20px; margin-top: 10px;">
                @if($currentSubscription?->plan)
                    <span class="badge badge-teal">{{ $currentSubscription->plan->displayName() }}@if($currentSubscription->isCancelled()) {{ __('account/dashboard.cancelling_suffix') }} @endif</span>
                @elseif($user->isActiveQuickPass())
                    <span class="badge badge-teal">{{ __('account/dashboard.quickpass_active', ['percent' => (int) round($user->cashbackRate() * 100)]) }}</span>
                @else
                    <span class="badge badge-slate">{{ __('account/dashboard.standard_member', ['percent' => (int) round($user->cashbackRate() * 100)]) }}</span>
                @endif
            </div>
            @if($currentSubscription)
                <div class="stat-sub">{{ __('account/dashboard.benefits_until', ['date' => $currentSubscription->ends_at?->translatedFormat('M j, Y')]) }}</div>
            @endif
        </div>
        <div class="stat-tile">
            <div class="stat-label">{{ __('account/dashboard.saved_addresses') }}</div>
            <div class="stat-value">{{ $addresses->count() }}</div>
            <div class="stat-sub">{{ $wishlist->count() === 1 ? __('account/dashboard.saved_item_one', ['count' => $wishlist->count()]) : __('account/dashboard.saved_item_many', ['count' => $wishlist->count()]) }}</div>
        </div>
    </div>

    <div class="account-grid" id="orders">
        <section class="panel card">
            <div style="display: flex; justify-content: space-between; align-items: center; gap: 10px; margin-bottom: 10px;">
                <h2 class="card-title" style="margin-bottom: 0;">{{ __('account/dashboard.recent_orders') }}</h2>
                <a href="{{ route('orders.index') }}" class="link-arrow">{{ __('account/dashboard.view_all') }} <x-icon name="arrow-right" :size="14" /></a>
            </div>

            @forelse($recentOrders as $order)
                <div class="list-row">
                    <div>
                        <a href="{{ route('orders.show', $order) }}" class="list-row-title">{{ $order->order_number }}</a>
                        <div class="list-row-sub">{{ $order->created_at?->translatedFormat('M j, g:i A') }} · {{ $order->deliveryZone?->displayName() }}</div>
                    </div>
                    <div class="list-row-end">
                        <strong>{{ format_egp($order->total, false) }}</strong>
                        <div><span class="badge badge-{{ $order->status->color() }}">{{ $order->status->label() }}</span></div>
                    </div>
                </div>
            @empty
                <div class="empty-state" style="padding: 30px 10px;">
                    <p style="margin-bottom: 14px;">{{ __('account/dashboard.no_orders') }}</p>
                    <a href="{{ route('shop.index') }}" class="btn btn-primary btn-sm">{{ __('account/dashboard.start_shopping') }}</a>
                </div>
            @endforelse
        </section>

        <section class="panel card" id="addresses">
            <h2 class="card-title">{{ __('account/dashboard.delivery_addresses') }}</h2>

            @forelse($addresses as $address)
                <div class="address-card">
                    <div>
                        <strong>{{ $address->displayLabel() }}</strong>
                        @if($address->is_default)
                            <span class="badge badge-teal" style="margin-inline-start: 6px;">{{ __('account/dashboard.default') }}</span>
                        @endif
                        <p>{{ $address->formatted_address }}</p>
                        @if($address->landmark)
                            <p>{{ __('account/dashboard.landmark_value', ['landmark' => $address->displayLandmark()]) }}</p>
                        @endif
                    </div>
                    <form method="POST" action="{{ route('account.addresses.destroy', $address) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" aria-label="{{ __('account/dashboard.remove_aria', ['label' => $address->displayLabel()]) }}">{{ __('account/dashboard.remove') }}</button>
                    </form>
                </div>
            @empty
                <p style="color: var(--qm-muted); font-size: 13px;">{{ __('account/dashboard.no_addresses') }}</p>
            @endforelse

            <details class="address-form" @if($addresses->isEmpty() || $errors->hasAny(['label', 'street', 'building', 'delivery_zone_id'])) open @endif>
                <summary class="btn btn-outline btn-sm">{{ __('account/dashboard.add_address') }}</summary>
                <form method="POST" action="{{ route('account.addresses.store') }}" style="margin-top: 12px;">
                    @csrf
                    <div class="inline-grid">
                        <div>
                            <label class="form-label" for="address-label">{{ __('account/dashboard.label') }}</label>
                            <input id="address-label" type="text" name="label" value="{{ old('label') }}" placeholder="{{ __('account/dashboard.label_placeholder') }}" required class="form-control">
                            @error('label')<span class="form-error">{{ $message }}</span>@enderror
                        </div>
                        <div>
                            <label class="form-label" for="address-zone">{{ __('account/dashboard.delivery_area') }}</label>
                            <select id="address-zone" name="delivery_zone_id" required class="form-control">
                                @foreach($zones as $zone)
                                    <option value="{{ $zone->id }}" @selected((int) old('delivery_zone_id') === $zone->id)>{{ $zone->displayName() }} ({{ $zone->displayCity() }})</option>
                                @endforeach
                            </select>
                            @error('delivery_zone_id')<span class="form-error">{{ $message }}</span>@enderror
                        </div>
                    </div>

                    <div class="inline-grid">
                        <div>
                            <label class="form-label" for="address-street">{{ __('account/dashboard.street') }}</label>
                            <input id="address-street" type="text" name="street" value="{{ old('street') }}" required class="form-control">
                            @error('street')<span class="form-error">{{ $message }}</span>@enderror
                        </div>
                        <div>
                            <label class="form-label" for="address-building">{{ __('account/dashboard.building') }}</label>
                            <input id="address-building" type="text" name="building" value="{{ old('building') }}" required class="form-control">
                            @error('building')<span class="form-error">{{ $message }}</span>@enderror
                        </div>
                    </div>

                    <div class="inline-grid">
                        <div>
                            <label class="form-label" for="address-floor">{{ __('account/dashboard.floor') }}</label>
                            <input id="address-floor" type="text" name="floor" value="{{ old('floor') }}" class="form-control">
                        </div>
                        <div>
                            <label class="form-label" for="address-apartment">{{ __('account/dashboard.apartment') }}</label>
                            <input id="address-apartment" type="text" name="apartment" value="{{ old('apartment') }}" class="form-control">
                        </div>
                    </div>

                    <div class="inline-grid">
                        <div>
                            <label class="form-label" for="address-landmark">{{ __('account/dashboard.landmark_label') }}</label>
                            <input id="address-landmark" type="text" name="landmark" value="{{ old('landmark') }}" class="form-control">
                        </div>
                        <div>
                            <label class="form-label" for="address-phone">{{ __('account/dashboard.contact_phone') }}</label>
                            <input id="address-phone" type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="form-control">
                            @error('phone')<span class="form-error">{{ $message }}</span>@enderror
                        </div>
                    </div>

                    <label class="checkbox-row">
                        <input type="checkbox" name="is_default" value="1" @checked(old('is_default'))> {{ __('account/dashboard.set_default') }}
                    </label>

                    <button type="submit" class="btn btn-primary btn-sm">{{ __('account/dashboard.save_address') }}</button>
                </form>
            </details>
        </section>
    </div>

    <section class="panel card" id="subscription" style="margin-bottom: 18px;">
        <div style="display: flex; justify-content: space-between; align-items: center; gap: 10px; flex-wrap: wrap; margin-bottom: 12px;">
            <div>
                <h2 class="card-title" style="margin-bottom: 2px;">{{ __('account/dashboard.membership_subscriptions') }}</h2>
                <p style="color: var(--qm-muted); font-size: 13px; margin: 0;">{{ __('account/dashboard.membership_note') }}</p>
            </div>
            <a href="{{ route('subscriptions.index') }}" class="btn btn-outline btn-sm">
                <x-icon name="crown" :size="14" /> {{ __('account/dashboard.manage_plans') }}
            </a>
        </div>

        @if($currentSubscription)
            <div class="subscription-active-panel" style="margin-bottom: 14px;">
                <div>
                    <strong style="font-size: 16px;">{{ $currentSubscription->plan?->displayName() ?? __('account/dashboard.quickpass_membership') }}</strong>
                    <p style="margin: 4px 0 0; font-size: 13px; color: var(--qm-muted);">
                        <span class="badge badge-{{ $currentSubscription->isCancelled() ? 'amber' : 'teal' }}">{{ $currentSubscription->isCancelled() ? __('account/dashboard.status_cancelled_active') : __('account/dashboard.status_active') }}</span>
                        {{ $currentSubscription->starts_at?->translatedFormat('M j, Y') }} → {{ $currentSubscription->ends_at?->translatedFormat('M j, Y') }}
                        @if($currentSubscription->plan?->free_delivery)
                            · {{ __('account/dashboard.free_delivery') }}
                        @endif
                        @if((float) ($currentSubscription->plan?->discount_percent ?? 0) > 0)
                            {{ __('account/dashboard.percent_off_orders', ['percent' => rtrim(rtrim(number_format((float) $currentSubscription->plan->discount_percent, 2), '0'), '.')]) }}
                        @endif
                    </p>
                </div>
                <div>
                    @if($currentSubscription->status === 'active')
                        <form method="POST" action="{{ route('subscriptions.cancel', $currentSubscription) }}">
                            @csrf
                            <button type="submit" class="btn btn-outline btn-sm">{{ __('account/dashboard.cancel_subscription') }}</button>
                        </form>
                    @endif
                </div>
            </div>
        @else
            <div class="alert alert-info" style="margin-bottom: 14px;">
                <span style="flex: 1;">{{ __('account/dashboard.not_subscribed') }}</span>
                <a href="{{ route('subscriptions.index') }}" class="btn btn-primary btn-sm">{{ __('account/dashboard.see_plans') }}</a>
            </div>
        @endif

        @if($subscriptionHistory->isNotEmpty())
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr><th>{{ __('account/dashboard.plan') }}</th><th>{{ __('account/dashboard.status') }}</th><th>{{ __('account/dashboard.started') }}</th><th>{{ __('account/dashboard.ends') }}</th><th>{{ __('account/dashboard.paid') }}</th></tr>
                    </thead>
                    <tbody>
                        @foreach($subscriptionHistory as $subscription)
                            <tr>
                                <td><strong>{{ $subscription->plan?->displayName() ?? __('account/dashboard.plan_fallback') }}</strong></td>
                                <td><span class="badge badge-{{ $subscription->status === 'active' ? 'teal' : ($subscription->status === 'cancelled' ? 'amber' : 'slate') }}">{{ __('account/dashboard.subscription_status_'.$subscription->status) }}</span></td>
                                <td>{{ $subscription->starts_at?->translatedFormat('M j, Y') }}</td>
                                <td>{{ $subscription->ends_at?->translatedFormat('M j, Y') }}</td>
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
            <h2 class="card-title">{{ __('account/dashboard.wallet_ledger') }}</h2>
            @forelse($walletTransactions as $transaction)
                <div class="list-row">
                    <div>
                        <div class="list-row-title">{{ $transaction->displayDescription() }}</div>
                        <div class="list-row-sub">{{ $transaction->type->label() }} · {{ $transaction->created_at?->translatedFormat('M j, Y') }}</div>
                    </div>
                    <span class="ledger-amount {{ $transaction->type->isAddition() ? 'credit' : 'debit' }}">
                        {{ $transaction->type->isAddition() ? '+' : '-' }}{{ format_egp($transaction->amount) }}
                    </span>
                </div>
            @empty
                <p style="color: var(--qm-muted); font-size: 13px;">{{ __('account/dashboard.no_wallet_activity') }}</p>
            @endforelse
        </section>

        <section class="panel card" id="profile">
            <h2 class="card-title">{{ __('account/dashboard.profile_details') }}</h2>
            <form method="POST" action="{{ route('account.profile.update') }}">
                @csrf
                @method('PATCH')
                <div class="form-group">
                    <label class="form-label" for="profile-name">{{ __('account/dashboard.full_name') }}</label>
                    <input id="profile-name" type="text" name="name" value="{{ old('name', $user->name) }}" required class="form-control">
                    @error('name')<span class="form-error">{{ $message }}</span>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label" for="profile-phone">{{ __('account/dashboard.mobile_number') }}</label>
                    <input id="profile-phone" type="text" name="phone" value="{{ old('phone', $user->phone) }}" required class="form-control">
                    @error('phone')<span class="form-error">{{ $message }}</span>@enderror
                </div>
                <div class="form-group">
                    <span class="form-label">{{ __('account/dashboard.email') }}</span>
                    <div class="form-control" style="background: var(--qm-cream); color: var(--qm-muted);">{{ $user->email }}</div>
                </div>
                <button type="submit" class="btn btn-primary btn-sm">{{ __('account/dashboard.update_profile') }}</button>
            </form>
        </section>
    </div>

    <section class="panel card" id="wishlist" style="margin-bottom: 18px;">
        <div style="display: flex; justify-content: space-between; align-items: center; gap: 10px; margin-bottom: 12px;">
            <h2 class="card-title" style="margin-bottom: 0;">{{ __('account/dashboard.saved_items') }}</h2>
            <span class="result-count">{{ $wishlist->count() === 1 ? __('account/dashboard.item_one', ['count' => $wishlist->count()]) : __('account/dashboard.item_many', ['count' => $wishlist->count()]) }}</span>
        </div>

        @if($wishlist->isEmpty())
            <p style="color: var(--qm-muted); font-size: 13px;">{{ __('account/dashboard.wishlist_empty') }}</p>
        @else
            <div class="wishlist-grid">
                @foreach($wishlist as $product)
                    @php $imageUrl = product_image_url($product->image_path); @endphp
                    <article class="wishlist-item">
                        <a href="{{ route('products.show', $product) }}">
                            @if($imageUrl)
                                <img src="{{ $imageUrl }}" alt="{{ $product->displayName() }}" loading="lazy">
                            @endif
                        </a>
                        <div class="wishlist-item-body">
                            <a href="{{ route('products.show', $product) }}"><strong>{{ $product->displayName() }}</strong></a>
                            <span>{{ format_egp($product->price, false) }}</span>
                            <form method="POST" action="{{ route('account.wishlist.toggle', $product) }}" style="margin-top: 8px;">
                                @csrf
                                <button type="submit" class="btn btn-outline btn-sm">{{ __('account/dashboard.remove') }}</button>
                            </form>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </section>

    <div class="account-grid">
        <section class="panel card" id="support">
            <h2 class="card-title">{{ __('account/dashboard.support_tickets') }}</h2>

            @forelse($tickets as $ticket)
                <div class="ticket-item">
                    <div style="display: flex; justify-content: space-between; align-items: center; gap: 8px;">
                        <strong>{{ $ticket->subject }}</strong>
                        <span class="badge badge-{{ $ticket->status->color() }}">{{ $ticket->status->label() }}</span>
                    </div>
                    <div class="list-row-sub">{{ $ticket->ticket_number }} · {{ $ticket->messages->count() === 1 ? __('account/dashboard.message_one', ['count' => $ticket->messages->count()]) : __('account/dashboard.message_many', ['count' => $ticket->messages->count()]) }} · {{ $ticket->created_at?->diffForHumans() }}</div>
                </div>
            @empty
                <p style="color: var(--qm-muted); font-size: 13px; margin-bottom: 14px;">{{ __('account/dashboard.no_tickets') }}</p>
            @endforelse

            <form method="POST" action="{{ route('account.tickets.store') }}" style="margin-top: 14px; padding-top: 14px; border-top: 1px solid var(--qm-border);">
                @csrf
                <div class="form-group">
                    <label class="form-label" for="ticket-subject">{{ __('account/dashboard.subject') }}</label>
                    <input id="ticket-subject" type="text" name="subject" value="{{ old('subject') }}" placeholder="{{ __('account/dashboard.subject_placeholder') }}" required class="form-control">
                    @error('subject')<span class="form-error">{{ $message }}</span>@enderror
                </div>
                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label" for="ticket-category">{{ __('account/dashboard.category') }}</label>
                        <select id="ticket-category" name="category" class="form-control">
                            <option value="order">{{ __('account/dashboard.category_order') }}</option>
                            <option value="wallet">{{ __('account/dashboard.category_wallet') }}</option>
                            <option value="quickpass">{{ __('account/dashboard.category_quickpass') }}</option>
                            <option value="coverage">{{ __('account/dashboard.category_coverage') }}</option>
                            <option value="other">{{ __('account/dashboard.category_other') }}</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="ticket-priority">{{ __('account/dashboard.priority') }}</label>
                        <select id="ticket-priority" name="priority" class="form-control">
                            <option value="normal">{{ __('account/dashboard.priority_normal') }}</option>
                            <option value="high">{{ __('account/dashboard.priority_high') }}</option>
                            <option value="low">{{ __('account/dashboard.priority_low') }}</option>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label" for="ticket-body">{{ __('account/dashboard.message') }}</label>
                    <textarea id="ticket-body" name="body" rows="3" placeholder="{{ __('account/dashboard.message_placeholder') }}" required class="form-control">{{ old('body') }}</textarea>
                    @error('body')<span class="form-error">{{ $message }}</span>@enderror
                </div>
                <button type="submit" class="btn btn-primary btn-sm">{{ __('account/dashboard.submit_ticket') }}</button>
            </form>
        </section>

        <section class="panel card">
            <div style="display: flex; justify-content: space-between; align-items: center; gap: 10px; margin-bottom: 10px;">
                <h2 class="card-title" style="margin-bottom: 0;">{{ __('account/dashboard.notifications') }}</h2>
                @if($user->unreadNotifications()->exists())
                    <form method="POST" action="{{ route('account.notifications.read') }}">
                        @csrf
                        <button type="submit" class="btn btn-ghost btn-sm">{{ __('account/dashboard.mark_all_read') }}</button>
                    </form>
                @endif
            </div>

            @forelse($notifications as $notification)
                <div class="notification-row">
                    <div>
                        @if($notification->unread())
                            <span class="unread-dot" aria-label="{{ __('account/dashboard.unread') }}"></span>
                        @endif
                        <strong>{{ $notification->data['title'] ?? __('account/dashboard.update_fallback') }}</strong>
                        <div class="list-row-sub">{{ $notification->data['message'] ?? '' }}</div>
                    </div>
                    <div class="list-row-end">
                        <span class="list-row-sub">{{ $notification->created_at?->diffForHumans() }}</span>
                        @if(! empty($notification->data['url']))
                            <div><a href="{{ url($notification->data['url']) }}" class="link-arrow" style="font-size: 12px;">{{ __('account/dashboard.open') }}</a></div>
                        @endif
                    </div>
                </div>
            @empty
                <p style="color: var(--qm-muted); font-size: 13px;">{{ __('account/dashboard.no_notifications') }}</p>
            @endforelse
        </section>
    </div>
@endsection
