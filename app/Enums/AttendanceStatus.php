<?php

namespace App\Enums;

enum AttendanceStatus: string
{
    case DRAFT = 'draft';
    case ACTIVE = 'active';
    case CLOSED = 'closed';
    case LOCKED = 'locked';

    public function label(): string
    {
        return match($this) {
            self::DRAFT => 'Draft',
            self::ACTIVE => 'Active',
            self::CLOSED => 'Closed',
            self::LOCKED => 'Locked',
        };
    }

    public function canTransitionTo(AttendanceStatus $newStatus): bool
    {
        return match($this) {
            self::DRAFT => in_array($newStatus, [self::ACTIVE]),
            self::ACTIVE => in_array($newStatus, [self::CLOSED]),
            self::CLOSED => in_array($newStatus, [self::ACTIVE, self::LOCKED]),
            self::LOCKED => false, // Locked is final, only admin can unlock
        };
    }

    public function isEditable(): bool
    {
        return $this !== self::LOCKED;
    }

    public function allowsScanning(): bool
    {
        return $this === self::ACTIVE;
    }
}
