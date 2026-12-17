@props([
    'label',
    'value',
    'hint' => '',
])

<div class="rounded-2xl border border-[var(--adm-border)] bg-[var(--adm-card)] p-5">
    <p class="text-xs font-medium text-[var(--adm-text-muted)]">{{ $label }}</p>
    <p class="mt-2 text-3xl font-semibold tracking-tight text-[var(--adm-text)]">{{ $value }}</p>
    @if ($hint !== '')
        <p class="mt-1.5 text-xs text-[var(--adm-text-subtle)]">{{ $hint }}</p>
    @endif
</div>
