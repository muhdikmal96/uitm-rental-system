@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full ps-3 pe-4 py-2 border-l-4 border-[var(--to-primary)] text-start text-base font-semibold text-[var(--to-deepest)] bg-[var(--to-ice)]/60 focus:outline-none focus:text-[var(--to-deepest)] focus:bg-[var(--to-ice)] focus:border-[var(--to-deep)] transition duration-150 ease-in-out'
            : 'block w-full ps-3 pe-4 py-2 border-l-4 border-transparent text-start text-base font-medium text-[var(--to-ink-secondary)] hover:text-[var(--to-deepest)] hover:bg-[var(--to-surface-tint)] hover:border-[var(--to-border-strong)] focus:outline-none focus:text-[var(--to-deepest)] focus:bg-[var(--to-surface-tint)] focus:border-[var(--to-border-strong)] transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
