@extends('layouts.admin')

@section('title', 'Manajemen User Admin')
@section('heading', 'Manajemen User & Role Admin')
@section('subheading', 'Kelola akun tim internal dan pembagian hak akses panel admin')

@section('content')
    <div class="space-y-5 pt-2">

        {{-- Filter & Primary Action Bar --}}
        <div class="flex flex-col justify-between gap-3 rounded-2xl border border-[var(--adm-border)] bg-[var(--adm-card)] p-4 lg:flex-row lg:items-center">
            <form method="GET" action="{{ route('admin.users.index') }}" class="flex flex-1 flex-wrap items-center gap-2.5">
                <input type="text"
                       name="q"
                       value="{{ $search }}"
                       placeholder="Cari nama atau email..."
                       class="h-10 min-w-[200px] flex-1 rounded-xl border border-[var(--adm-border)] bg-[var(--adm-panel)] px-3.5 text-xs text-[var(--adm-text)] placeholder:text-[var(--adm-text-subtle)] focus:border-[var(--adm-accent)] focus:outline-none">

                <select name="role"
                        class="h-10 rounded-xl border border-[var(--adm-border)] bg-[var(--adm-panel)] px-3 text-xs text-[var(--adm-text)] focus:border-[var(--adm-accent)] focus:outline-none">
                    <option value="">Semua Role</option>
                    @foreach ($roles as $role)
                        <option value="{{ $role->value }}" {{ $selectedRole === $role->value ? 'selected' : '' }}>
                            {{ $role->label() }}
                        </option>
                    @endforeach
                </select>

                <select name="status"
                        class="h-10 rounded-xl border border-[var(--adm-border)] bg-[var(--adm-panel)] px-3 text-xs text-[var(--adm-text)] focus:border-[var(--adm-accent)] focus:outline-none">
                    <option value="">Semua Status</option>
                    <option value="active" {{ $selectedStatus === 'active' ? 'selected' : '' }}>Aktif</option>
                    <option value="inactive" {{ $selectedStatus === 'inactive' ? 'selected' : '' }}>Nonaktif</option>
                </select>

                <button type="submit"
                        class="h-10 rounded-xl bg-[var(--adm-elevated)] px-4 text-xs font-medium text-[var(--adm-text)] transition-colors hover:opacity-90">
                    Filter
                </button>

                @if ($search !== '' || $selectedRole !== '' || $selectedStatus !== '')
                    <a href="{{ route('admin.users.index') }}"
                       class="inline-flex h-10 items-center rounded-xl px-3 text-xs text-[var(--adm-text-muted)] hover:text-[var(--adm-text)]">
                        Reset
                    </a>
                @endif
            </form>

            <a href="{{ route('admin.users.create') }}"
               class="inline-flex h-10 shrink-0 items-center justify-center gap-2 rounded-full bg-[var(--adm-accent)] px-5 text-xs font-semibold text-[var(--adm-on-accent)] transition-colors hover:bg-[var(--adm-accent-hover)]">
                <span class="material-symbols-rounded !text-[16px]">add</span>
                <span>Tambah User Admin</span>
            </a>
        </div>

        {{-- Users Table --}}
        @if ($users->isEmpty())
            <x-admin.empty-state
                title="Tidak ada user admin ditemukan"
                description="Sesuaikan kata kunci pencarian atau tambahkan akun admin baru."
            />
        @else
            <div class="overflow-hidden rounded-2xl border border-[var(--adm-border)] bg-[var(--adm-card)]">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="border-b border-[var(--adm-border)] bg-[var(--adm-panel)]/70 text-xs uppercase tracking-wider text-[var(--adm-text-subtle)]">
                            <tr>
                                <th class="px-5 py-3.5 font-medium">Nama & Email</th>
                                <th class="px-5 py-3.5 font-medium">Role</th>
                                <th class="px-5 py-3.5 font-medium">Status</th>
                                <th class="px-5 py-3.5 font-medium">Terdaftar</th>
                                <th class="px-5 py-3.5 text-right font-medium">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[var(--adm-border)]/70">
                            @foreach ($users as $user)
                                @php
                                    $isSelf = auth()->id() === $user->id;
                                @endphp
                                <tr class="transition-colors hover:bg-[var(--adm-elevated)]/40">
                                    <td class="px-5 py-4">
                                        <div class="flex items-center gap-2">
                                            <span class="font-medium text-[var(--adm-text)]">{{ $user->name }}</span>
                                            @if ($isSelf)
                                                <span class="rounded bg-[var(--adm-elevated)] px-1.5 py-0.5 text-[10px] font-medium text-[var(--adm-accent)]">Anda</span>
                                            @endif
                                        </div>
                                        <p class="mt-0.5 text-xs text-[var(--adm-text-muted)]">{{ $user->email }}</p>
                                    </td>
                                    <td class="px-5 py-4">
                                        <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium {{ $user->role->badgeClass() }}">
                                            {{ $user->role->label() }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-4">
                                        @if ($user->is_active)
                                            <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-500/15 px-2.5 py-0.5 text-xs font-medium text-emerald-700 dark:text-emerald-300">
                                                <span class="h-1.5 w-1.5 rounded-full bg-emerald-500 dark:bg-emerald-400"></span>
                                                Aktif
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1.5 rounded-full bg-zinc-500/15 px-2.5 py-0.5 text-xs font-medium text-zinc-600 dark:text-zinc-300">
                                                <span class="h-1.5 w-1.5 rounded-full bg-zinc-400"></span>
                                                Nonaktif
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-5 py-4 text-xs text-[var(--adm-text-muted)]">
                                        {{ $user->created_at?->format('d M Y') ?? '-' }}
                                    </td>
                                    <td class="px-5 py-4 text-right">
                                        <div class="inline-flex items-center justify-end gap-2">
                                            <a href="{{ route('admin.users.edit', $user) }}"
                                               class="inline-flex h-8 items-center rounded-full border border-[var(--adm-border)] bg-[var(--adm-elevated)] px-3.5 text-xs font-medium text-[var(--adm-text)] transition-colors hover:border-[var(--adm-accent)]/40">
                                                Edit
                                            </a>

                                            @if (! $isSelf)
                                                <button type="button"
                                                        data-confirm-delete
                                                        data-delete-action="{{ route('admin.users.destroy', $user) }}"
                                                        data-delete-label="akun {{ $user->name }} ({{ $user->email }})"
                                                        class="inline-flex h-8 items-center rounded-full border border-rose-500/30 bg-rose-500/10 px-3.5 text-xs font-medium text-rose-600 transition-colors hover:bg-rose-500/20 dark:text-rose-300">
                                                    Hapus
                                                </button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if ($users->hasPages())
                    <div class="border-t border-[var(--adm-border)] px-5 py-3.5">
                        {{ $users->links() }}
                    </div>
                @endif
            </div>
        @endif

    </div>
@endsection
