@php
    /** @var \App\Models\User|null $managedUser */
    $managedUser = $managedUser ?? null;
    $isEdit = $managedUser !== null;
    $isSelf = $isEdit && auth()->id() === $managedUser->id;
    $selectedRoleValue = old('role', $managedUser?->role->value ?? \App\Enums\UserRole::ContentManager->value);
    $isActiveChecked = (bool) old('is_active', $managedUser?->is_active ?? true);
@endphp

<div class="space-y-5">
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
        {{-- Name --}}
        <div>
            <label for="name" class="mb-1.5 block text-xs font-medium text-[var(--adm-text-muted)]">
                Nama Lengkap <span class="text-rose-500">*</span>
            </label>
            <input id="name"
                   name="name"
                   type="text"
                   required
                   maxlength="120"
                   value="{{ old('name', $managedUser?->name ?? '') }}"
                   placeholder="Nama lengkap anggota tim"
                   class="h-11 w-full rounded-xl border border-[var(--adm-border)] bg-[var(--adm-panel)] px-3.5 text-sm text-[var(--adm-text)] placeholder:text-[var(--adm-text-subtle)] focus:border-[var(--adm-accent)] focus:outline-none">
            @error('name')
                <p class="mt-1 text-xs text-rose-500 dark:text-rose-300">{{ $message }}</p>
            @enderror
        </div>

        {{-- Email --}}
        <div>
            <label for="email" class="mb-1.5 block text-xs font-medium text-[var(--adm-text-muted)]">
                Alamat Email <span class="text-rose-500">*</span>
            </label>
            <input id="email"
                   name="email"
                   type="email"
                   required
                   maxlength="255"
                   value="{{ old('email', $managedUser?->email ?? '') }}"
                   placeholder="nama@palpod.id"
                   class="h-11 w-full rounded-xl border border-[var(--adm-border)] bg-[var(--adm-panel)] px-3.5 text-sm text-[var(--adm-text)] placeholder:text-[var(--adm-text-subtle)] focus:border-[var(--adm-accent)] focus:outline-none">
            @error('email')
                <p class="mt-1 text-xs text-rose-500 dark:text-rose-300">{{ $message }}</p>
            @enderror
        </div>
    </div>

    {{-- Role Selector --}}
    <div>
        <label class="mb-2 block text-xs font-medium text-[var(--adm-text-muted)]">
            Role Hak Akses <span class="text-rose-500">*</span>
        </label>
        <div class="grid grid-cols-1 gap-3 md:grid-cols-3">
            @foreach ($roles as $role)
                <label class="flex cursor-pointer flex-col rounded-2xl border border-[var(--adm-border)] bg-[var(--adm-panel)] p-4 transition-colors has-[:checked]:border-[var(--adm-accent)] has-[:checked]:bg-[var(--adm-accent-soft)]">
                    <div class="flex items-center justify-between">
                        <span class="text-sm font-medium text-[var(--adm-text)]">{{ $role->label() }}</span>
                        <input type="radio"
                               name="role"
                               value="{{ $role->value }}"
                               {{ $selectedRoleValue === $role->value ? 'checked' : '' }}
                               class="h-4 w-4 accent-[var(--adm-accent)]">
                    </div>
                    <p class="mt-2 text-xs leading-relaxed text-[var(--adm-text-muted)]">{{ $role->description() }}</p>
                </label>
            @endforeach
        </div>
        @if ($isSelf)
            <p class="mt-1.5 text-xs text-[var(--adm-text-subtle)]">Catatan: Role Super Admin pada akun Anda sendiri tidak dapat diturunkan.</p>
        @endif
        @error('role')
            <p class="mt-1 text-xs text-rose-500 dark:text-rose-300">{{ $message }}</p>
        @enderror
    </div>

    {{-- Password --}}
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
        <div>
            <label for="password" class="mb-1.5 block text-xs font-medium text-[var(--adm-text-muted)]">
                Kata Sandi
                @if ($isEdit)
                    <span class="text-[var(--adm-text-subtle)]">(kosongkan jika tidak diubah)</span>
                @else
                    <span class="text-rose-500">*</span>
                @endif
            </label>
            <input id="password"
                   name="password"
                   type="password"
                   {{ $isEdit ? '' : 'required' }}
                   autocomplete="new-password"
                   placeholder="Minimal 8 karakter"
                   class="h-11 w-full rounded-xl border border-[var(--adm-border)] bg-[var(--adm-panel)] px-3.5 text-sm text-[var(--adm-text)] placeholder:text-[var(--adm-text-subtle)] focus:border-[var(--adm-accent)] focus:outline-none">
            @error('password')
                <p class="mt-1 text-xs text-rose-500 dark:text-rose-300">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password_confirmation" class="mb-1.5 block text-xs font-medium text-[var(--adm-text-muted)]">
                Konfirmasi Kata Sandi
                @if (! $isEdit)
                    <span class="text-rose-500">*</span>
                @endif
            </label>
            <input id="password_confirmation"
                   name="password_confirmation"
                   type="password"
                   {{ $isEdit ? '' : 'required' }}
                   autocomplete="new-password"
                   placeholder="Ulangi kata sandi"
                   class="h-11 w-full rounded-xl border border-[var(--adm-border)] bg-[var(--adm-panel)] px-3.5 text-sm text-[var(--adm-text)] placeholder:text-[var(--adm-text-subtle)] focus:border-[var(--adm-accent)] focus:outline-none">
        </div>
    </div>

    {{-- Active Toggle --}}
    <div class="rounded-2xl border border-[var(--adm-border)] bg-[var(--adm-panel)] p-4">
        <input type="hidden" name="is_active" value="0">
        <label for="is_active" class="flex cursor-pointer items-start gap-3">
            <input id="is_active"
                   name="is_active"
                   type="checkbox"
                   value="1"
                   {{ $isActiveChecked ? 'checked' : '' }}
                   class="mt-0.5 h-4 w-4 rounded border-[var(--adm-border)] bg-[var(--adm-card)] accent-[var(--adm-accent)]">
            <div>
                <span class="block text-sm font-medium text-[var(--adm-text)]">Status Akun Aktif</span>
                <span class="mt-0.5 block text-xs text-[var(--adm-text-muted)]">
                    Jika dinonaktifkan, pengguna tidak dapat masuk dan sesi yang sedang berjalan otomatis dihentikan.
                </span>
            </div>
        </label>
        @error('is_active')
            <p class="mt-1.5 text-xs text-rose-500 dark:text-rose-300">{{ $message }}</p>
        @enderror
    </div>
</div>
