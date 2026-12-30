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
            self::SuperAdmin => __('enums.user_role.super_admin'),
            self::Admin => __('enums.user_role.admin'),
            self::OperationsManager => __('enums.user_role.operations_manager'),
            self::SupportAgent => __('enums.user_role.support_agent'),
            self::Rider => __('enums.user_role.rider'),
            self::StoreOwner => __('enums.user_role.store_owner'),
            self::Customer => __('enums.user_role.customer'),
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
