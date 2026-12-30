<?php

namespace App\Services;

use App\Models\Store;
use Closure;

class StoreContext
{
    private ?Store $store = null;

    private bool $resolved = false;

    public function set(?Store $store): void
    {
        $this->store = $store;
        $this->resolved = true;
    }

    public function forget(): void
    {
        $this->store = null;
        $this->resolved = false;
    }

    public function hasStore(): bool
    {
        return $this->store !== null;
    }

    public function id(): int
    {
        return $this->store()->getKey();
    }

    public function store(): Store
    {
        if ($this->store !== null) {
            return $this->store;
        }

        if (! $this->resolved) {
            $this->store = Store::defaultStore();
            $this->resolved = true;
        }

        return $this->store ??= Store::defaultStore();
    }

    public function cacheKey(string $key, ?int $storeId = null): string
    {
        return 'quickman.store.'.($storeId ?? $this->id()).'.'.$key;
    }

    /**
     * Run a callback while another store is the active tenant context.
     *
     * @template TReturn
     *
     * @param  Closure(): TReturn  $callback
     * @return TReturn
     */
    public function run(Store $store, Closure $callback): mixed
    {
        $previous = $this->store;
        $wasResolved = $this->resolved;

        $this->set($store);

        try {
            return $callback();
        } finally {
            $this->store = $previous;
            $this->resolved = $wasResolved;
        }
    }
}
