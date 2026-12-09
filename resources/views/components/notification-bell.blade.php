@php
    $user = Auth::user();
    $unreadCount = $user ? $user->unreadNotifications->count() : 0;
    $notifications = $user ? $user->notifications()->take(10)->get() : collect();
@endphp

<div x-data="{
    open: false,
    unreadCount: {{ $unreadCount }},
    markingAll: false,
    pollTimer: null,
    init() {
        this.pollTimer = setInterval(() => {
            if (document.visibilityState === 'visible') {
                this.refreshFeed();
            }
        }, 15000);
        document.addEventListener('visibilitychange', () => {
            if (document.visibilityState === 'visible') {
                this.refreshFeed();
            }
        });
    },
    async refreshFeed() {
        try {
            const res = await fetch('{{ route('notifications.feed') }}', {
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
            });
            if (!res.ok) return;
            const payload = await res.json();
            if (typeof payload.unread_count === 'number') {
                this.unreadCount = payload.unread_count;
            }
            if (typeof payload.html === 'string' && this.$refs.list) {
                this.$refs.list.innerHTML = payload.html;
            }
        } catch (e) {
            // Ignore transient network errors during background polling
        }
    },
    async markAllRead() {
        this.markingAll = true;
        try {
            const res = await fetch('{{ route('notifications.markAllRead') }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                }
            });
            if (res.ok) {
                this.unreadCount = 0;
                // Visually mark items as read
                document.querySelectorAll('.notification-unread-dot').forEach(el => el.remove());
                document.querySelectorAll('.notification-item-unread').forEach(el => {
                    el.classList.remove('bg-[var(--to-ice)]/45', 'hover:bg-[var(--to-ice)]/70');
                    el.classList.add('bg-white', 'hover:bg-[var(--to-surface-tint)]');
                });
            }
        } catch (e) {
            console.error('Failed to mark all as read', e);
        } finally {
            this.markingAll = false;
        }
    }
}"
class="relative"
@click.outside="open = false"
@close.stop="open = false">

    <!-- Bell Trigger Button -->
    <button @click="open = !open; if (open) refreshFeed();"
        type="button"
        class="relative p-2.5 text-[var(--to-ink-secondary)] hover:text-[var(--to-deepest)] hover:bg-[var(--to-ice)]/60 rounded-xl transition focus:outline-none cursor-pointer"
        title="Notifications">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
        </svg>

        <!-- Unread Counter Badge -->
        <span x-show="unreadCount > 0"
            x-cloak
            class="absolute top-0.5 right-0.5 flex items-center justify-center min-w-[16px] h-4 px-1 text-[9px] leading-none font-bold text-white bg-rose-500 rounded-full ring-2 ring-white shadow-xs"
            x-text="unreadCount > 99 ? '99+' : unreadCount">
            {{ $unreadCount > 99 ? '99+' : $unreadCount }}
        </span>
    </button>

    <!-- Dropdown Panel -->
    <div x-show="open"
        x-cloak
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 scale-95 translate-y-1"
        x-transition:enter-end="opacity-100 scale-100 translate-y-0"
        x-transition:leave="transition ease-in duration-100"
        x-transition:leave-start="opacity-100 scale-100 translate-y-0"
        x-transition:leave-end="opacity-0 scale-95 translate-y-1"
        class="absolute right-0 mt-2 w-80 sm:w-96 bg-white rounded-2xl shadow-2xl border border-[var(--to-border-strong)] z-50 overflow-hidden divide-y divide-[var(--to-border)]"
        style="display: none;">

        <!-- Header -->
        <div class="px-4 py-3 bg-[var(--to-surface-tint)] flex items-center justify-between">
            <div class="flex items-center gap-2">
                <span class="text-xs font-black uppercase tracking-wider text-[var(--to-deepest)]">Notifications</span>
                <span x-show="unreadCount > 0"
                    x-cloak
                    class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-[var(--to-ice)] text-[var(--to-deepest)] border border-[var(--to-border-strong)]">
                    <span x-text="unreadCount"></span> new
                </span>
            </div>

            <!-- Mark all as read button -->
            <button @click="markAllRead()"
                type="button"
                :disabled="markingAll || unreadCount === 0"
                class="text-[11px] font-bold text-[var(--to-deep)] hover:text-[var(--to-primary)] transition disabled:opacity-40 disabled:cursor-not-allowed cursor-pointer">
                <span x-show="!markingAll">Mark all as read</span>
                <span x-show="markingAll" x-cloak>Updating...</span>
            </button>
        </div>

        <!-- Notification List -->
        <div x-ref="list" class="max-h-80 sm:max-h-96 overflow-y-auto divide-y divide-[var(--to-border)]/70">
            @include('components.notification-bell-items', ['notifications' => $notifications])
        </div>

        <!-- Footer -->
        <div class="px-4 py-2.5 bg-[var(--to-surface-tint)] flex items-center justify-between">
            <a href="{{ route('notifications.preferences') }}"
                class="text-[11px] font-bold text-[var(--to-deep)] hover:text-[var(--to-primary)] transition flex items-center gap-1.5">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
                <span>Email Preferences</span>
            </a>
            <span class="text-[10px] text-[var(--to-ink-muted)] font-semibold tracking-wider uppercase">UiTM NR Portal</span>
        </div>
    </div>
</div>
