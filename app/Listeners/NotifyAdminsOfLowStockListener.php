<?php

namespace App\Listeners;

use App\Enums\UserRole;
use App\Events\LowStockDetected;
use App\Models\User;
use App\Notifications\LowStockAlertNotification;
use Illuminate\Support\Facades\Notification;

class NotifyAdminsOfLowStockListener
{
    public function handle(LowStockDetected $event): void
    {
        $staff = User::query()
            ->where('store_id', $event->product->store_id)
            ->whereIn('role', [UserRole::SuperAdmin->value, UserRole::Admin->value, UserRole::OperationsManager->value])
            ->get();

        if ($staff->isNotEmpty()) {
            Notification::send($staff, new LowStockAlertNotification($event->product));
        }
    }
}
