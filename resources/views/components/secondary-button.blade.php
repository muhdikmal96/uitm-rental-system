<button {{ $attributes->merge(['type' => 'button', 'class' => 'btn-clay-soft inline-flex items-center justify-center px-4 py-2.5 text-xs font-bold text-[var(--to-deepest)] uppercase tracking-widest focus:outline-none focus:ring-2 focus:ring-[var(--to-primary)] focus:ring-offset-2 disabled:opacity-25 cursor-pointer']) }}>
    {{ $slot }}
</button>
