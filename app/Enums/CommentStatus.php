<?php

namespace App\Enums;

enum CommentStatus: string
{
    case Pending = 'pending';
    case Approved = 'approved';
    case Rejected = 'rejected';

    /**
     * Get the Indonesian display label for the comment moderation status.
     */
    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Menunggu',
            self::Approved => 'Disetujui',
            self::Rejected => 'Ditolak',
        };
    }

    /**
     * Get Light/Dark compatible Tailwind CSS classes for the status badge.
     */
    public function badgeClass(): string
    {
        return match ($this) {
            self::Pending => 'bg-amber-500/15 text-amber-700 border border-amber-500/30 dark:text-amber-300 dark:border-amber-400/30',
            self::Approved => 'bg-emerald-500/15 text-emerald-700 border border-emerald-500/30 dark:text-emerald-300 dark:border-emerald-400/30',
            self::Rejected => 'bg-rose-500/15 text-rose-700 border border-rose-500/30 dark:text-rose-300 dark:border-rose-400/30',
        };
    }
}
