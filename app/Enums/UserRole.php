<?php

namespace App\Enums;

enum UserRole: string
{
    case SuperAdmin = 'super_admin';
    case ContentManager = 'content_manager';
    case OperationsManager = 'operations_manager';

    /**
     * Get the human-readable Indonesian display label for the role.
     */
    public function label(): string
    {
        return match ($this) {
            self::SuperAdmin => 'Super Admin',
            self::ContentManager => 'Tim Konten',
            self::OperationsManager => 'Tim Operasional',
        };
    }

    /**
     * Get a concise summary of what this role manages.
     */
    public function description(): string
    {
        return match ($this) {
            self::SuperAdmin => 'Akses penuh ke seluruh modul, manajemen akun admin, dan integrasi Google OAuth.',
            self::ContentManager => 'Kelola Video Podcast, Audio Podcast, moderasi komentar, rencana produksi, dan lihat analitik YouTube.',
            self::OperationsManager => 'Kelola inventaris peralatan, peminjaman alat, data anggota, dan lihat jadwal produksi.',
        };
    }

    /**
     * Get Tailwind CSS classes for rendering the role badge.
     */
    public function badgeClass(): string
    {
        return match ($this) {
            self::SuperAdmin => 'bg-[#6a38f3]/12 text-[#5224d1] border border-[#6a38f3]/30 dark:bg-[#d0bcff]/20 dark:text-[#d0bcff] dark:border-[#d0bcff]/40',
            self::ContentManager => 'bg-sky-500/15 text-sky-700 border border-sky-500/30 dark:text-sky-300 dark:border-sky-400/30',
            self::OperationsManager => 'bg-emerald-500/15 text-emerald-700 border border-emerald-500/30 dark:text-emerald-300 dark:border-emerald-400/30',
        };
    }
}
