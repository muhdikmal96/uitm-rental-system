@php
    $user = Auth::user();
    $unreadCount = $user ? $user->unreadNotifications->count() : 0;
    $notifications = $user ? $user->notifications()->take(10)->get() : collect();
@endphp

<div x-data="{
    open: false,
    unreadCount: {{ $unreadCount }},
    markingAll: false,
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
    <button @click="open = !open"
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
        <div class="max-h-80 sm:max-h-96 overflow-y-auto divide-y divide-[var(--to-border)]/70">
            @forelse ($notifications as $notification)
                @php
                    $isUnread = $notification->unread();
                    $data = $notification->data;
                    $type = $data['type'] ?? 'general';
                    $icon = $data['icon'] ?? 'bell';
                    $actionUrl = $data['action_url'] ?? '#';
                @endphp

                <form method="POST" action="{{ route('notifications.markAsRead', $notification->id) }}" class="m-0 p-0">
                    @csrf
                    <button type="submit"
                        data-no-loader
                        data-loading-text="Opening notification..."
                        class="w-full text-left p-3.5 transition flex items-start gap-3 cursor-pointer {{ $isUnread ? 'notification-item-unread bg-[var(--to-ice)]/45 hover:bg-[var(--to-ice)]/70' : 'bg-white hover:bg-[var(--to-surface-tint)]' }}">

                        <!-- Icon Badge -->
                        <div class="flex-shrink-0 mt-0.5 w-8 h-8 rounded-xl flex items-center justify-center
                            {{ $type === 'chat_message' ? 'bg-sky-100 text-sky-700' : '' }}
                            {{ $type === 'property_verification' && ($data['status'] ?? '') === 'verified' ? 'bg-emerald-100 text-emerald-700' : '' }}
                            {{ $type === 'property_verification' && ($data['status'] ?? '') === 'rejected' ? 'bg-rose-100 text-rose-700' : '' }}
                            {{ $type === 'property_verification' && in_array($data['status'] ?? '', ['submitted', 'pending_review']) ? 'bg-amber-100 text-amber-800' : '' }}
                            {{ $type === 'landlord_report' ? 'bg-rose-100 text-rose-700' : '' }}
                            {{ $type === 'identity_verification' ? 'bg-[var(--to-ice)] text-[var(--to-deep)]' : '' }}
                            {{ $type === 'room_application' && ($data['application_type'] ?? '') === 'approved' ? 'bg-emerald-100 text-emerald-700' : '' }}
                            {{ $type === 'room_application' && ($data['application_type'] ?? '') === 'rejected' ? 'bg-rose-100 text-rose-700' : '' }}
                            {{ $type === 'room_application' && ($data['application_type'] ?? '') === 'new_application' ? 'bg-[var(--to-ice)] text-[var(--to-deep)]' : '' }}
                            {{ $type === 'housemate_request' ? 'bg-teal-100 text-teal-800' : '' }}
                            {{ !in_array($type, ['chat_message', 'property_verification', 'landlord_report', 'identity_verification', 'room_application', 'housemate_request']) ? 'bg-[var(--to-well)] text-[var(--to-ink-secondary)]' : '' }}">

                            @if ($type === 'chat_message')
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                                </svg>
                            @elseif ($type === 'property_verification' && ($data['status'] ?? '') === 'verified')
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                            @elseif ($type === 'property_verification' && ($data['status'] ?? '') === 'rejected')
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                </svg>
                            @elseif ($type === 'property_verification')
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                                </svg>
                            @elseif ($type === 'landlord_report')
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                </svg>
                            @elseif ($type === 'identity_verification')
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0" />
                                </svg>
                            @elseif ($type === 'room_application' && ($data['application_type'] ?? '') === 'approved')
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                            @elseif ($type === 'room_application' && ($data['application_type'] ?? '') === 'rejected')
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            @elseif ($type === 'housemate_request')
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                </svg>
                            @else
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                </svg>
                            @endif
                        </div>

                        <!-- Content Details -->
                        <div class="flex-1 min-w-0 pr-1">
                            <div class="flex items-center justify-between gap-1">
                                <p class="text-xs font-bold text-[var(--to-deepest)] truncate">
                                    {{ $data['title'] ?? 'Notification' }}
                                </p>
                                @if ($isUnread)
                                    <span class="notification-unread-dot w-2 h-2 rounded-full bg-[var(--to-primary)] flex-shrink-0"></span>
                                @endif
                            </div>
                            <p class="text-[11px] text-[var(--to-ink-secondary)] line-clamp-2 mt-0.5 leading-snug">
                                {{ $data['message'] ?? '' }}
                            </p>
                            <span class="text-[10px] text-[var(--to-ink-muted)] font-medium block mt-1">
                                {{ $notification->created_at->diffForHumans() }}
                            </span>
                        </div>
                    </button>
                </form>
            @empty
                <!-- Empty State -->
                <div class="py-10 px-4 text-center">
                    <div class="w-12 h-12 rounded-2xl bg-[var(--to-ice)] border border-[var(--to-border-strong)] text-[var(--to-deep)] flex items-center justify-center mx-auto mb-2.5 shadow-inner">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                        </svg>
                    </div>
                    <p class="text-xs font-bold text-[var(--to-deepest)]">You're all caught up!</p>
                    <p class="text-[11px] text-[var(--to-ink-muted)] mt-0.5">No notifications at the moment.</p>
                </div>
            @endforelse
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
