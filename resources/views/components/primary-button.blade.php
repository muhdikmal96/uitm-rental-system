<button {{ $attributes->merge(['type' => 'submit', 'class' => 'btn-clay-primary inline-flex items-center justify-center px-4 py-2.5 text-xs uppercase tracking-widest focus:outline-none focus:ring-2 focus:ring-[var(--to-primary)] focus:ring-offset-2 cursor-pointer']) }}>
    {{ $slot }}
</button>
