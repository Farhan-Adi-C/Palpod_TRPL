@if (session('success'))
    <div data-alert-box
         role="status"
         class="mb-5 flex items-center justify-between gap-3 rounded-2xl border border-emerald-500/30 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-700 dark:text-emerald-200">
        <div class="flex items-center gap-2.5">
            <span class="material-symbols-rounded icon-filled shrink-0 text-emerald-600 dark:text-emerald-400 !text-[20px]">check_circle</span>
            <span>{{ session('success') }}</span>
        </div>
        <button type="button" data-dismiss-alert aria-label="Tutup pesan" class="text-emerald-600 hover:text-emerald-900 dark:text-emerald-300 dark:hover:text-white">
            <span class="material-symbols-rounded !text-[16px]">close</span>
        </button>
    </div>
@endif

@if (session('error'))
    <div data-alert-box
         role="alert"
         class="mb-5 flex items-center justify-between gap-3 rounded-2xl border border-rose-500/35 bg-rose-500/10 px-4 py-3 text-sm text-rose-700 dark:text-rose-200">
        <div class="flex items-center gap-2.5">
            <span class="material-symbols-rounded icon-filled shrink-0 text-rose-600 dark:text-rose-400 !text-[20px]">error</span>
            <span>{{ session('error') }}</span>
        </div>
        <button type="button" data-dismiss-alert aria-label="Tutup pesan" class="text-rose-600 hover:text-rose-900 dark:text-rose-300 dark:hover:text-white">
            <span class="material-symbols-rounded !text-[16px]">close</span>
        </button>
    </div>
@endif
