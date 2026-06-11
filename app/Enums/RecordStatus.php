<?php

namespace App\Enums;

enum RecordStatus: string
{
    case Pending = 'pending';
    case InReview = 'in_review';
    case Approved = 'approved';
    case Rejected = 'rejected';
    case Completed = 'completed';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Pending',
            self::InReview => 'In Review',
            self::Approved => 'Approved',
            self::Rejected => 'Rejected',
            self::Completed => 'Completed',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::Pending => 'bg-secondary',
            self::InReview => 'bg-info',
            self::Approved => 'bg-success',
            self::Rejected => 'bg-danger',
            self::Completed => 'bg-primary',
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
