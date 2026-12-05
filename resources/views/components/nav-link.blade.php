@props(['active'])

@php
$classes = ($active ?? false)
            ? 'inline-flex items-center px-1 pt-1 border-b-2 border-[var(--to-primary)] text-sm font-semibold leading-5 text-[var(--to-deepest)] focus:outline-none focus:border-[var(--to-deep)] transition duration-150 ease-in-out'
            : 'inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium leading-5 text-[var(--to-ink-muted)] hover:text-[var(--to-deepest)] hover:border-[var(--to-border-strong)] focus:outline-none focus:text-[var(--to-deepest)] focus:border-[var(--to-border-strong)] transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
