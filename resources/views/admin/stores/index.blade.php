@extends('layouts.admin')
@section('title', 'Stores')
@section('section', 'Platform')
@section('heading', 'Stores')

@section('content')
    <div class="adm-page-head">
        <div>
            <h2 style="font-size: 20px;">Storefronts &amp; hubs</h2>
            <p>Each store has its own catalog, orders, staff, zones and settings. Switch between stores or update brand details.</p>
        </div>
    </div>

    @error('store')
        <div class="adm-alert adm-alert-error" role="alert"><span>{{ $message }}</span></div>
    @enderror

    <div class="adm-stack">
        @forelse($stores as $store)
            @php
                $stats = $storeStats[$store->id] ?? ['customers' => 0, 'products' => 0, 'orders' => 0, 'revenue' => 0];
                $isCurrent = (($currentStore ?? null)?->id === $store->id);
                $isEditing = old('store_slug') === $store->slug;
                $field = fn (string $key, mixed $default = null) => $isEditing ? old($key, $default) : $default;
            @endphp

            <section class="adm-card">
                <div class="adm-card-head">
                    <div>
                        <h3 style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                            {{ $store->name }}
                            @if($store->is_default)
                                <span class="badge badge-indigo">Default</span>
                            @endif
                            <span class="badge badge-{{ $store->is_active ? 'teal' : 'slate' }}">{{ $store->is_active ? 'Active' : 'Inactive' }}</span>
                            <span class="badge badge-{{ $store->isApproved() ? 'teal' : ($store->isPending() ? 'amber' : 'rose') }}">{{ $store->statusLabel() }}</span>
                            <span class="badge badge-slate">{{ $store->typeLabel() }}</span>
                        </h3>
                        <p>
                            {{ $store->city ?: 'No city set' }} · <span class="adm-code">{{ $store->slug }}</span>
                            @if($store->domain)
                                · {{ $store->domain }}
                            @endif
                            · {{ $store->typeLabel() }}
                        </p>
                    </div>
                    <div class="adm-table-actions">
                        <form method="POST" action="{{ route('admin.stores.switch') }}">
                            @csrf
                            <input type="hidden" name="store_id" value="{{ $store->id }}">
                            <button type="submit" class="adm-btn adm-btn-light adm-btn-sm" @disabled(! $store->is_active || $isCurrent)>
                                {{ $isCurrent ? 'Current store' : 'Switch to store' }}
                            </button>
                        </form>
                    </div>
                </div>

                <div class="adm-grid-4" style="margin-bottom: 16px;">
                    <div class="stat-card">
                        <div class="stat-label">Customers</div>
                        <div class="stat-value">{{ number_format($stats['customers']) }}</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-label">Products</div>
                        <div class="stat-value">{{ number_format($stats['products']) }}</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-label">Orders</div>
                        <div class="stat-value">{{ number_format($stats['orders']) }}</div>
                    </div>
                    <div class="stat-card stat-card-dark">
                        <div class="stat-label">Revenue</div>
                        <div class="stat-value">{{ format_egp($stats['revenue'], false) }}</div>
                    </div>
                </div>

                @if(! $store->isDefault())
                    <div class="adm-grid-2" style="margin-bottom: 16px;">
                        <div>
                            <div class="adm-section-label">Owner &amp; application</div>
                            <div class="adm-dl">
                                <div>
                                    <span>Store owner</span>
                                    <strong>{{ $store->owner?->name ?? $store->applicant_name ?? '—' }}</strong>
                                </div>
                                <div>
                                    <span>Owner email</span>
                                    <strong>{{ $store->owner?->email ?? $store->applicant_email ?? '—' }}</strong>
                                </div>
                                <div>
                                    <span>Phone</span>
                                    <strong>{{ $store->owner?->phone ?? $store->applicant_phone ?? $store->phone ?? '—' }}</strong>
                                </div>
                                <div>
                                    <span>Business license</span>
                                    <strong>{{ $store->business_license ?: 'Not provided' }}</strong>
                                </div>
                            </div>
                            @if($store->rejection_reason)
                                <p class="adm-small" style="margin-top: 8px; color: #b32626;"><strong>Rejection reason:</strong> {{ $store->rejection_reason }}</p>
                            @endif
                        </div>
                        <div>
                            <div class="adm-section-label">Marketplace controls</div>
                            <div class="adm-toolbar" style="margin-bottom: 10px;">
                                @if(! $store->isApproved())
                                    <form method="POST" action="{{ route('admin.stores.approve', $store) }}">
                                        @csrf
                                        <button type="submit" class="adm-btn adm-btn-primary adm-btn-sm">
                                            <x-icon name="check" :size="14" /> Approve store
                                        </button>
                                    </form>
                                @endif
                                @if($store->isApproved())
                                    <form method="POST" action="{{ route('admin.stores.suspend', $store) }}" data-confirm="Suspend {{ $store->name }} from the marketplace?">
                                        @csrf
                                        <button type="submit" class="adm-btn adm-btn-danger adm-btn-sm">Suspend</button>
                                    </form>
                                @elseif($store->isSuspended() || $store->isRejected())
                                    <form method="POST" action="{{ route('admin.stores.reactivate', $store) }}">
                                        @csrf
                                        <button type="submit" class="adm-btn adm-btn-light adm-btn-sm">Reactivate</button>
                                    </form>
                                @endif
                            </div>
                            @if($store->isPending() || ! $store->isApproved())
                                <details>
                                    <summary class="adm-btn adm-btn-light adm-btn-sm">Reject application</summary>
                                    <form method="POST" action="{{ route('admin.stores.reject', $store) }}" style="margin-top: 10px;">
                                        @csrf
                                        <div class="adm-field">
                                            <label class="adm-label" for="rejection-reason-{{ $store->id }}">Rejection reason</label>
                                            <textarea id="rejection-reason-{{ $store->id }}" name="rejection_reason" rows="2" required class="adm-textarea" placeholder="Let the owner know why the application was rejected."></textarea>
                                        </div>
                                        <button type="submit" class="adm-btn adm-btn-danger adm-btn-sm">Reject store</button>
                                    </form>
                                </details>
                            @endif
                        </div>
                    </div>
                @endif

                <details class="adm-store-edit" @if($isEditing) open @endif>
                    <summary class="adm-btn adm-btn-light adm-btn-sm">Edit store details</summary>

                    <form method="POST" action="{{ route('admin.stores.update', $store) }}" style="margin-top: 16px;">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="store_slug" value="{{ $store->slug }}">

                        <div class="adm-form-grid">
                            <div class="adm-field">
                                <label class="adm-label" for="store-name-{{ $store->id }}">Store name</label>
                                <input id="store-name-{{ $store->id }}" type="text" name="name" value="{{ $field('name', $store->name) }}" required class="adm-input">
                                @if($isEditing) @error('name')<span class="adm-error">{{ $message }}</span>@enderror @endif
                            </div>
                            <div class="adm-field">
                                <label class="adm-label" for="store-domain-{{ $store->id }}">Custom domain</label>
                                <input id="store-domain-{{ $store->id }}" type="text" name="domain" value="{{ $field('domain', $store->domain) }}" placeholder="alex.quickman.eg" class="adm-input">
                                @if($isEditing) @error('domain')<span class="adm-error">{{ $message }}</span>@enderror @endif
                            </div>
                            <div class="adm-field">
                                <label class="adm-label" for="store-tagline-{{ $store->id }}">Tagline</label>
                                <input id="store-tagline-{{ $store->id }}" type="text" name="tagline" value="{{ $field('tagline', $store->tagline) }}" class="adm-input">
                            </div>
                            <div class="adm-field">
                                <label class="adm-label" for="store-city-{{ $store->id }}">City</label>
                                <input id="store-city-{{ $store->id }}" type="text" name="city" value="{{ $field('city', $store->city) }}" class="adm-input">
                            </div>
                            <div class="adm-field">
                                <label class="adm-label" for="store-email-{{ $store->id }}">Contact email</label>
                                <input id="store-email-{{ $store->id }}" type="email" name="email" value="{{ $field('email', $store->email) }}" class="adm-input">
                            </div>
                            <div class="adm-field">
                                <label class="adm-label" for="store-phone-{{ $store->id }}">Contact phone</label>
                                <input id="store-phone-{{ $store->id }}" type="text" name="phone" value="{{ $field('phone', $store->phone) }}" class="adm-input">
                            </div>
                            <div class="adm-field">
                                <label class="adm-label" for="store-address-{{ $store->id }}">Address</label>
                                <input id="store-address-{{ $store->id }}" type="text" name="address" value="{{ $field('address', $store->address) }}" class="adm-input">
                            </div>
                            <div class="adm-field">
                                <label class="adm-label" for="store-color-{{ $store->id }}">Primary color</label>
                                <input id="store-color-{{ $store->id }}" type="text" name="primary_color" value="{{ $field('primary_color', $store->primary_color) }}" class="adm-input">
                            </div>
                        </div>

                        <div class="adm-check-row">
                            <label class="adm-check">
                                <input type="checkbox" name="is_active" value="1" @checked($isEditing ? old('is_active') : $store->is_active)>
                                Storefront active
                            </label>
                        </div>

                        <button type="submit" class="adm-btn adm-btn-primary">Save store</button>
                    </form>
                </details>
            </section>
        @empty
            <div class="adm-card"><p class="adm-empty">No stores found.</p></div>
        @endforelse
    </div>
@endsection
