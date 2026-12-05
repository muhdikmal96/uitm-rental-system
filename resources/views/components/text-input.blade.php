@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-[var(--to-border-strong)] bg-[var(--to-surface-tint)] text-[var(--to-deepest)] focus:border-[var(--to-primary)] focus:ring-2 focus:ring-[var(--to-primary)]/20 rounded-xl shadow-inner transition']) }}>
