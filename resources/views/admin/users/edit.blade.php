@extends('layouts.admin')

@section('title', 'Edit User Admin')
@section('heading', 'Edit User Admin')
@section('subheading', 'Perbarui profil, role, atau status aktif akun admin')

@section('content')
    <div class="mx-auto max-w-3xl pt-2">
        <form method="POST"
              action="{{ route('admin.users.update', $managedUser) }}"
              class="rounded-2xl border border-[var(--adm-border)] bg-[var(--adm-card)] p-6 sm:p-8">
            @csrf
            @method('PUT')

            @include('admin.users._form', ['managedUser' => $managedUser])

            <div class="mt-7 flex items-center justify-end gap-3 border-t border-[var(--adm-border)] pt-5">
                <a href="{{ route('admin.users.index') }}"
                   class="inline-flex h-11 items-center rounded-full border border-[var(--adm-border)] bg-[var(--adm-elevated)] px-5 text-xs font-medium text-[var(--adm-text)] transition-colors hover:opacity-90">
                    Batal
                </a>
                <button type="submit"
                        class="inline-flex h-11 items-center rounded-full bg-[var(--adm-accent)] px-6 text-xs font-semibold text-[var(--adm-on-accent)] transition-colors hover:bg-[var(--adm-accent-hover)]">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
@endsection
