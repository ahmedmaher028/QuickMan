<?php

namespace Tests\Unit;

use App\Enums\OrderStatus;
use App\Enums\UserRole;
use PHPUnit\Framework\TestCase;

class OrderStatusTest extends TestCase
{
    public function test_pending_order_can_move_to_confirmed_or_cancelled(): void
    {
        $this->assertTrue(OrderStatus::Pending->canTransitionTo(OrderStatus::Confirmed));
        $this->assertTrue(OrderStatus::Pending->canTransitionTo(OrderStatus::Cancelled));
        $this->assertFalse(OrderStatus::Pending->canTransitionTo(OrderStatus::Delivered));
    }

    public function test_delivered_order_cannot_transition_back_to_preparing(): void
    {
        $this->assertFalse(OrderStatus::Delivered->canTransitionTo(OrderStatus::Preparing));
        $this->assertTrue(OrderStatus::Delivered->canTransitionTo(OrderStatus::Refunded));
        $this->assertTrue(OrderStatus::Delivered->isTerminal());
    }

    public function test_user_role_admin_access_helper(): void
    {
        $this->assertTrue(UserRole::SuperAdmin->canAccessAdmin());
        $this->assertTrue(UserRole::OperationsManager->canAccessAdmin());
        $this->assertFalse(UserRole::Customer->canAccessAdmin());
        $this->assertFalse(UserRole::Rider->canAccessAdmin());
    }
}
