<?php

namespace App\Enums;

enum ContentStatus: string
{
    case Draft = 'draft';
    case Published = 'published';
    case Archived = 'archived';

    /**
     * Get the Indonesian display label for the content status.
     */
    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Draf',
            self::Published => 'Terbit',
            self::Archived => 'Arsip',
        };
    }

    /**
     * Get Light/Dark compatible Tailwind CSS classes for the status badge.
     */
    public function badgeClass(): string
    {
        return match ($this) {
            self::Draft => 'bg-amber-500/15 text-amber-700 border border-amber-500/30 dark:text-amber-300 dark:border-amber-400/30',
            self::Published => 'bg-emerald-500/15 text-emerald-700 border border-emerald-500/30 dark:text-emerald-300 dark:border-emerald-400/30',
            self::Archived => 'bg-zinc-500/15 text-zinc-600 border border-zinc-500/30 dark:text-zinc-300 dark:border-zinc-400/30',
        };
    }
}
