<?php

namespace App\Enums;

enum UserRole: string
{
    case SuperAdmin = 'super_admin';
    case Admin = 'admin';
    case OperationsManager = 'operations_manager';
    case SupportAgent = 'support_agent';
    case Rider = 'rider';
    case StoreOwner = 'store_owner';
    case Customer = 'customer';

    public function label(): string
    {
        return match ($this) {
            self::SuperAdmin => 'Super Admin',
            self::Admin => 'Admin',
            self::OperationsManager => 'Operations Manager',
            self::SupportAgent => 'Support Agent',
            self::Rider => 'QuickMan Rider',
            self::StoreOwner => 'Store Owner',
            self::Customer => 'Customer',
        };
    }

    public function canAccessAdmin(): bool
    {
        return in_array($this, [
            self::SuperAdmin,
            self::Admin,
            self::OperationsManager,
            self::SupportAgent,
        ], true);
    }

    public function isStaff(): bool
    {
        return $this !== self::Customer;
    }

    public function color(): string
    {
        return match ($this) {
            self::SuperAdmin => 'orange',
            self::Admin => 'indigo',
            self::OperationsManager => 'teal',
            self::SupportAgent => 'sky',
            self::Rider => 'amber',
            self::StoreOwner => 'teal',
            self::Customer => 'slate',
        };
    }
}
