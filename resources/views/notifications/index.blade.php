<x-layouts.app :title="'Notifications'">
    @push('styles')
        <link rel="stylesheet" href="{{ asset('css/notifications-scoped.css') }}">
    @endpush

    <div class="dwcc-notif-page">
        <header class="dwcc-notif-header">
            <div class="dwcc-notif-heading">
                <p class="dwcc-notif-eyebrow">Notification history</p>
                <h1>Notifications</h1>
                <p>Review updates addressed to your authenticated account.</p>
            </div>
            @if($notifications->total() > 0)
                <form method="POST" action="{{ route('notifications.read-all') }}" class="dwcc-notif-mark-all">
                    @csrf
                    <button class="dwcc-notif-button dwcc-notif-button--secondary" type="submit">Mark all as read</button>
                </form>
            @endif
        </header>

        @if(session('status'))
            <div class="dwcc-notif-alert" role="status">{{ session('status') }}</div>
        @endif

        @if($notifications->total() > 0)
            <nav class="dwcc-notif-filters" aria-label="Filter notifications" role="group">
                <button class="dwcc-notif-filter is-active" type="button" data-notification-filter="all" aria-pressed="true">All</button>
                <button class="dwcc-notif-filter" type="button" data-notification-filter="unread" aria-pressed="false">Unread</button>
                <button class="dwcc-notif-filter" type="button" data-notification-filter="approved" aria-pressed="false">Approved</button>
                <button class="dwcc-notif-filter" type="button" data-notification-filter="pending" aria-pressed="false">Pending</button>
            </nav>
        @endif

        <section class="dwcc-notif-list" data-notification-list aria-label="Notifications">
            @include('notifications.partials.list')
        </section>

        @if($notifications->hasPages())
            <div class="dwcc-notif-pagination">{{ $notifications->links() }}</div>
        @endif
    </div>

    <script>
        (() => {
            const page = document.querySelector('.dwcc-notif-page');
            const list = page?.querySelector('[data-notification-list]');
            if (!page || !list) return;

            const filters = [...page.querySelectorAll('[data-notification-filter]')];
            let activeFilter = 'all';
            const emptyMessage = document.createElement('div');
            emptyMessage.className = 'dwcc-notif-filter-empty';
            emptyMessage.textContent = 'No notifications match this filter.';
            emptyMessage.hidden = true;
            list.append(emptyMessage);

            const applyFilter = () => {
                if (!emptyMessage.isConnected) list.append(emptyMessage);
                const cards = [...list.querySelectorAll('[data-notification-card]')];
                let visibleCount = 0;

                cards.forEach((card) => {
                    const matches = activeFilter === 'all'
                        || (activeFilter === 'unread' && card.dataset.readState === 'unread')
                        || card.dataset.filterStatus === activeFilter;
                    card.hidden = !matches;
                    if (matches) visibleCount += 1;
                });

                emptyMessage.hidden = cards.length === 0 || visibleCount > 0;
            };

            filters.forEach((filter) => {
                filter.addEventListener('click', () => {
                    activeFilter = filter.dataset.notificationFilter;
                    filters.forEach((tab) => {
                        const selected = tab === filter;
                        tab.classList.toggle('is-active', selected);
                        tab.setAttribute('aria-pressed', String(selected));
                    });
                    applyFilter();
                });
            });

            new MutationObserver(applyFilter).observe(list, { childList: true });
            applyFilter();
        })();
    </script>
</x-layouts.app>
