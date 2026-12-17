<dialog id="confirm-delete-dialog"
        class="m-auto w-full max-w-md rounded-2xl border border-[var(--adm-border)] bg-[var(--adm-panel)] p-6 text-[var(--adm-text)] shadow-2xl backdrop:bg-black/60">
    <h3 class="text-lg font-medium text-[var(--adm-text)]">Konfirmasi Penghapusan</h3>
    <p class="mt-2 text-sm leading-relaxed text-[var(--adm-text-muted)]">
        Apakah Anda yakin ingin menghapus <span id="confirm-delete-label" class="font-semibold text-[var(--adm-text)]">item ini</span>? Tindakan ini tidak dapat dibatalkan.
    </p>

    <form id="confirm-delete-form" method="POST" action="" class="mt-6 flex items-center justify-end gap-2.5">
        @csrf
        @method('DELETE')

        <button type="button"
                data-close-delete-dialog
                class="h-10 rounded-full border border-[var(--adm-border)] bg-[var(--adm-elevated)] px-5 text-xs font-medium text-[var(--adm-text)] transition-colors hover:opacity-90">
            Batal
        </button>
        <button type="submit"
                class="h-10 rounded-full bg-rose-600 px-5 text-xs font-semibold text-white transition-colors hover:bg-rose-500">
            Ya, Hapus
        </button>
    </form>
</dialog>
