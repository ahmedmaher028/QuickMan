@extends('layouts.admin')
@section('title', __('admin/stores/index.title'))
@section('section', __('admin/stores/index.section'))
@section('heading', __('admin/stores/index.heading'))

@section('content')
    <div class="adm-page-head">
        <div>
            <h2 style="font-size: 20px;">{{ __('admin/stores/index.page_heading') }}</h2>
            <p>{{ __('admin/stores/index.subtitle') }}</p>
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
                                <span class="badge badge-indigo">{{ __('admin/stores/index.default') }}</span>
                            @endif
                            <span class="badge badge-{{ $store->is_active ? 'teal' : 'slate' }}">{{ $store->is_active ? __('admin/stores/index.active') : __('admin/stores/index.inactive') }}</span>
                            <span class="badge badge-{{ $store->isApproved() ? 'teal' : ($store->isPending() ? 'amber' : 'rose') }}">{{ $store->statusLabel() }}</span>
                            <span class="badge badge-slate">{{ $store->typeLabel() }}</span>
                        </h3>
                        <p>
                            {{ $store->displayCity() ?: __('admin/stores/index.no_city') }} · <span class="adm-code">{{ $store->slug }}</span>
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
                                {{ $isCurrent ? __('admin/stores/index.current_store') : __('admin/stores/index.switch_store') }}
                            </button>
                        </form>
                    </div>
                </div>

                <div class="adm-grid-4" style="margin-bottom: 16px;">
                    <div class="stat-card">
                        <div class="stat-label">{{ __('admin/stores/index.customers') }}</div>
                        <div class="stat-value">{{ number_format($stats['customers']) }}</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-label">{{ __('admin/stores/index.products') }}</div>
                        <div class="stat-value">{{ number_format($stats['products']) }}</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-label">{{ __('admin/stores/index.orders') }}</div>
                        <div class="stat-value">{{ number_format($stats['orders']) }}</div>
                    </div>
                    <div class="stat-card stat-card-dark">
                        <div class="stat-label">{{ __('admin/stores/index.revenue') }}</div>
                        <div class="stat-value">{{ format_egp($stats['revenue'], false) }}</div>
                    </div>
                </div>

                @if(! $store->isDefault())
                    <div class="adm-grid-2" style="margin-bottom: 16px;">
                        <div>
                            <div class="adm-section-label">{{ __('admin/stores/index.owner_application') }}</div>
                            <div class="adm-dl">
                                <div>
                                    <span>{{ __('admin/stores/index.store_owner') }}</span>
                                    <strong>{{ $store->owner?->name ?? $store->applicant_name ?? '—' }}</strong>
                                </div>
                                <div>
                                    <span>{{ __('admin/stores/index.owner_email') }}</span>
                                    <strong>{{ $store->owner?->email ?? $store->applicant_email ?? '—' }}</strong>
                                </div>
                                <div>
                                    <span>{{ __('admin/stores/index.phone') }}</span>
                                    <strong>{{ $store->owner?->phone ?? $store->applicant_phone ?? $store->phone ?? '—' }}</strong>
                                </div>
                                <div>
                                    <span>{{ __('admin/stores/index.business_license') }}</span>
                                    <strong>{{ $store->business_license ?: __('admin/stores/index.not_provided') }}</strong>
                                </div>
                            </div>
                            @if($store->rejection_reason)
                                <p class="adm-small adm-text-danger" style="margin-top: 8px;"><strong>{{ __('admin/stores/index.rejection_reason') }}</strong> {{ $store->rejection_reason }}</p>
                            @endif
                        </div>
                        <div>
                            <div class="adm-section-label">{{ __('admin/stores/index.marketplace_controls') }}</div>
                            <div class="adm-toolbar" style="margin-bottom: 10px;">
                                @if(! $store->isApproved())
                                    <form method="POST" action="{{ route('admin.stores.approve', $store) }}">
                                        @csrf
                                        <button type="submit" class="adm-btn adm-btn-primary adm-btn-sm">
                                            <x-icon name="check" :size="14" /> {{ __('admin/stores/index.approve_store') }}
                                        </button>
                                    </form>
                                @endif
                                @if($store->isApproved())
                                    <form method="POST" action="{{ route('admin.stores.suspend', $store) }}" data-confirm="{{ __('admin/stores/index.suspend_confirm', ['name' => $store->name]) }}">
                                        @csrf
                                        <button type="submit" class="adm-btn adm-btn-danger adm-btn-sm">{{ __('admin/stores/index.suspend') }}</button>
                                    </form>
                                @elseif($store->isSuspended() || $store->isRejected())
                                    <form method="POST" action="{{ route('admin.stores.reactivate', $store) }}">
                                        @csrf
                                        <button type="submit" class="adm-btn adm-btn-light adm-btn-sm">{{ __('admin/stores/index.reactivate') }}</button>
                                    </form>
                                @endif
                            </div>
                            @if($store->isPending() || ! $store->isApproved())
                                <details>
                                    <summary class="adm-btn adm-btn-light adm-btn-sm">{{ __('admin/stores/index.reject_application') }}</summary>
                                    <form method="POST" action="{{ route('admin.stores.reject', $store) }}" style="margin-top: 10px;">
                                        @csrf
                                        <div class="adm-field">
                                            <label class="adm-label" for="rejection-reason-{{ $store->id }}">{{ __('admin/stores/index.rejection_reason_label') }}</label>
                                            <textarea id="rejection-reason-{{ $store->id }}" name="rejection_reason" rows="2" required class="adm-textarea" placeholder="{{ __('admin/stores/index.rejection_placeholder') }}"></textarea>
                                        </div>
                                        <button type="submit" class="adm-btn adm-btn-danger adm-btn-sm">{{ __('admin/stores/index.reject_store') }}</button>
                                    </form>
                                </details>
                            @endif
                        </div>
                    </div>
                @endif

                <details class="adm-store-edit" @if($isEditing) open @endif>
                    <summary class="adm-btn adm-btn-light adm-btn-sm">{{ __('admin/stores/index.edit_store_details') }}</summary>

                    <form method="POST" action="{{ route('admin.stores.update', $store) }}" style="margin-top: 16px;">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="store_slug" value="{{ $store->slug }}">

                        <div class="adm-form-grid">
                            <div class="adm-field">
                                <label class="adm-label" for="store-name-{{ $store->id }}">{{ __('admin/stores/index.store_name') }}</label>
                                <input id="store-name-{{ $store->id }}" type="text" name="name" value="{{ $field('name', $store->name) }}" required class="adm-input">
                                @if($isEditing) @error('name')<span class="adm-error">{{ $message }}</span>@enderror @endif
                            </div>
                            <div class="adm-field">
                                <label class="adm-label" for="store-domain-{{ $store->id }}">{{ __('admin/stores/index.custom_domain') }}</label>
                                <input id="store-domain-{{ $store->id }}" type="text" name="domain" value="{{ $field('domain', $store->domain) }}" placeholder="alex.quickman.eg" class="adm-input">
                                @if($isEditing) @error('domain')<span class="adm-error">{{ $message }}</span>@enderror @endif
                            </div>
                            <div class="adm-field">
                                <label class="adm-label" for="store-tagline-{{ $store->id }}">{{ __('admin/stores/index.tagline') }}</label>
                                <input id="store-tagline-{{ $store->id }}" type="text" name="tagline" value="{{ $field('tagline', $store->tagline) }}" class="adm-input">
                            </div>
                            <div class="adm-field">
                                <label class="adm-label" for="store-city-{{ $store->id }}">{{ __('admin/stores/index.city') }}</label>
                                <input id="store-city-{{ $store->id }}" type="text" name="city" value="{{ $field('city', $store->city) }}" class="adm-input">
                            </div>
                            <div class="adm-field">
                                <label class="adm-label" for="store-email-{{ $store->id }}">{{ __('admin/stores/index.contact_email') }}</label>
                                <input id="store-email-{{ $store->id }}" type="email" name="email" value="{{ $field('email', $store->email) }}" class="adm-input">
                            </div>
                            <div class="adm-field">
                                <label class="adm-label" for="store-phone-{{ $store->id }}">{{ __('admin/stores/index.contact_phone') }}</label>
                                <input id="store-phone-{{ $store->id }}" type="text" name="phone" value="{{ $field('phone', $store->phone) }}" class="adm-input">
                            </div>
                            <div class="adm-field">
                                <label class="adm-label" for="store-address-{{ $store->id }}">{{ __('admin/stores/index.address') }}</label>
                                <input id="store-address-{{ $store->id }}" type="text" name="address" value="{{ $field('address', $store->address) }}" class="adm-input">
                            </div>
                            <div class="adm-field">
                                <label class="adm-label" for="store-color-{{ $store->id }}">{{ __('admin/stores/index.primary_color') }}</label>
                                <input id="store-color-{{ $store->id }}" type="text" name="primary_color" value="{{ $field('primary_color', $store->primary_color) }}" class="adm-input">
                            </div>
                        </div>

                        <div class="adm-check-row">
                            <label class="adm-check">
                                <input type="checkbox" name="is_active" value="1" @checked($isEditing ? old('is_active') : $store->is_active)>
                                {{ __('admin/stores/index.storefront_active') }}
                            </label>
                        </div>

                        <button type="submit" class="adm-btn adm-btn-primary">{{ __('admin/stores/index.save_store') }}</button>
                    </form>
                </details>
            </section>
        @empty
            <div class="adm-card"><p class="adm-empty">{{ __('admin/stores/index.empty') }}</p></div>
        @endforelse
    </div>
@endsection
