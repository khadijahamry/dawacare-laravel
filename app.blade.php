<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'DawaCare')</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

       body {
    font-family: Arial, sans-serif;
    background-color: #f4f8f7;
    background-image:
        radial-gradient(rgba(38, 139, 128, 0.045) 1px, transparent 1px),
        linear-gradient(180deg, #f4f8f7 0%, #eaf3f0 100%);
    background-size: 22px 22px, 100% 100%;
    background-attachment: fixed;
    color: #1f2d3d;
    min-height: 100vh;
    display: flex;
    flex-direction: column;
}

        .app-layout {
            display: flex;
            flex: 1;
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            width: 260px;
            background-color: #ffffff;
            border-right: 1px solid #e6ecea;
            padding: 22px 16px;
            flex-shrink: 0;
            display: flex;
            flex-direction: column;
        }

        .brand-box {
            padding: 0 8px 20px 8px;
            margin-bottom: 16px;
            border-bottom: 1px solid #f0f4f3;
        }

        .brand-logo {
            display: block;
            margin-bottom: 14px;
        }

        .brand-logo img {
            width: 155px;
            height: auto;
            max-width: 100%;
            object-fit: contain;
            display: block;
        }

        .logo {
            color: #268b80;
            font-size: 25px;
            font-weight: bold;
        }

        .menu-section-title {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.6px;
            color: #9ca3af;
            text-transform: uppercase;
            padding: 0 12px;
            margin: 14px 0 8px 0;
        }

        .sidebar-menu {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 11px 14px;
            border-radius: 10px;
            text-decoration: none;
            color: #4b5563;
            font-size: 14px;
            font-weight: 500;
            transition: background-color 0.2s ease, color 0.2s ease;
        }

        .sidebar-link:hover:not(.is-disabled) {
            background-color: #f2f8f6;
            color: #268b80;
        }

        .sidebar-link.is-active {
            background-color: #e3f3ee;
            color: #1f7a70;
            font-weight: 700;
        }

        .logout-box {
            margin-top: auto;
            padding-top: 20px;
            border-top: 1px solid #f0f4f3;
        }

        .btn-logout {
            width: 100%;
            background-color: #fff0f0;
            color: #d9534f;
            border: 1px solid #f5c2c2;
            padding: 9px 14px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 600;
            margin-top: auto
            cursor: pointer;
            transition: background-color 0.2s ease, color 0.2s ease;
        }

        .btn-logout:hover {
            background-color: #d9534f;
            color: #ffffff;
        }

        /* Main area */
        .main-wrapper {
            flex: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
        }

        .topbar {
            background-color: #ffffff;
            border-bottom: 1px solid #e6ecea;
            padding: 16px 28px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
        }

        .topbar-title {
            font-size: 15px;
            color: #6b7280;
            font-weight: 500;
        }

        .topbar-actions {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        /* Notification Bell & Dropdown */
        .notif-dropdown-wrapper {
            position: relative;
        }

        .notif-bell-btn {
            position: relative;
            width: 40px;
            height: 40px;
            border-radius: 999px;
            border: 1px solid #e3ece9;
            background-color: #f8fbfa;
            color: #1f2d3d;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: background-color 0.2s ease, border-color 0.2s ease, transform 0.15s ease;
        }

        .notif-bell-btn:hover {
            background-color: #e6f4f1;
            border-color: #b7dfd6;
            color: #268b80;
            transform: translateY(-1px);
        }

        .notif-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            min-width: 19px;
            height: 19px;
            padding: 0 5px;
            border-radius: 999px;
            background-color: #e11d48;
            color: #ffffff;
            font-size: 11px;
            font-weight: 700;
            line-height: 19px;
            text-align: center;
            box-shadow: 0 2px 6px rgba(225, 29, 72, 0.35);
        }

        .notif-badge.is-hidden {
            display: none;
        }

        .notif-panel {
            display: none;
            position: absolute;
            top: calc(100% + 10px);
            right: 0;
            width: 360px;
            max-width: calc(100vw - 32px);
            background-color: #ffffff;
            border: 1px solid #e6ecea;
            border-radius: 14px;
            box-shadow: 0 12px 30px rgba(31, 45, 61, 0.15);
            z-index: 500;
            overflow: hidden;
        }

        .notif-panel.is-open {
            display: block;
        }

        .notif-panel-header {
            padding: 14px 16px;
            border-bottom: 1px solid #eef2f1;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: #ffffff;
        }

        .notif-panel-title {
            font-size: 16px;
            font-weight: 700;
            color: #1f2d3d;
        }

        .notif-panel-sub {
            font-size: 11.5px;
            font-weight: 600;
            color: #1f7a70;
            background-color: #e3f3ee;
            padding: 3px 9px;
            border-radius: 999px;
        }

        .notif-list {
            max-height: 340px;
            overflow-y: auto;
        }

        .notif-item {
            position: relative;
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 12px 16px 12px 22px;
            text-decoration: none;
            border-bottom: 1px solid #f2f5f4;
            transition: background-color 0.18s ease;
        }

        .notif-item:last-child {
            border-bottom: none;
        }

        .notif-item:hover {
            background-color: #f4faf8;
        }

        .notif-unread-dot {
            position: absolute;
            left: 9px;
            top: 20px;
            width: 7px;
            height: 7px;
            border-radius: 999px;
            background-color: #2563eb;
        }

        .notif-item.is-opened .notif-unread-dot {
            display: none;
        }

        .notif-item-content {
            flex: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
            gap: 3px;
        }

        .notif-item-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
        }

        .notif-item-title {
            font-size: 13px;
            font-weight: 700;
            color: #1f2d3d;
        }

        .notif-tag {
            font-size: 10.5px;
            font-weight: 700;
            padding: 2px 7px;
            border-radius: 999px;
            flex-shrink: 0;
        }

        .notif-tag.intake {
            background-color: #e3f3ee;
            color: #1f7a70;
        }

        .notif-tag.stock {
            background-color: #fff3df;
            color: #a87322;
        }

        .notif-item-desc {
            font-size: 12px;
            color: #6b7280;
            line-height: 1.45;
        }

        .notif-empty {
            padding: 24px 16px;
            text-align: center;
            font-size: 13px;
            color: #6b7280;
        }

        .user-badge {
            display: inline-flex;
            align-items: center;
            background-color: #e6f4f1;
            color: #268b80;
            padding: 8px 18px;
            border-radius: 999px;
            font-weight: 700;
            font-size: 14px;
            text-decoration: none;
            transition: background-color 0.2s ease, transform 0.15s ease;
        }

        .user-badge:hover {
            background-color: #d4ece7;
            transform: translateY(-1px);
        }

        .content-area {
            padding: 28px;
            flex: 1;
            padding-bottom: 40px;
        }

        footer {
    width: 100%;
    background: #263d4b;
    color: white;
    text-align: center;
    padding: 18px;
    font-size: 13px;
}

        @media (max-width: 850px) {
            .app-layout {
    display: flex;
    flex: 1;
    min-height: calc(100vh - 54px);
}

            .sidebar {
                width: 100%;
                border-right: none;
                border-bottom: 1px solid #e6ecea;
            }
        }
    </style>

    {{-- حيدنا @vite باش ما يطلعش Vite manifest not found --}}
    @yield('styles')
</head>
<body>
@php
    $topbarNotifications = collect();

    if (auth()->check()) {
        $user = auth()->user();

        if (class_exists(\App\Models\Intake::class)) {
            try {
                $todayIntakes = \App\Models\Intake::with('medication')
                    ->whereHas('medication', function ($query) use ($user) {
                        $query->where('user_id', $user->id);
                    })
                    ->whereIn('status', ['pending', 'postponed'])
                    ->whereDate('scheduled_at', \Carbon\Carbon::today())
                    ->orderBy('scheduled_at')
                    ->get();

                foreach ($todayIntakes as $intake) {
                    $dueTime = ($intake->status === 'postponed' && $intake->postponed_until)
                        ? \Carbon\Carbon::parse($intake->postponed_until)
                        : \Carbon\Carbon::parse($intake->scheduled_at);

                    $isDueNow = $dueTime->lte(\Carbon\Carbon::now());
                    $medName = $intake->medication->name ?? 'Médicament';
                    $medDosage = trim((string) ($intake->medication->dosage ?? ''));
                    $title = $medDosage !== '' ? ($medName . ' (' . $medDosage . ')') : $medName;

                    $topbarNotifications->push([
                        'id' => 'intake-' . $intake->id . '-' . $dueTime->format('Hi'),
                        'type' => 'intake',
                        'tag' => 'Rappel',
                        'title' => $title,
                        'desc' => $isDueNow
                            ? 'Rappel de prise : à prendre depuis ' . $dueTime->format('H:i')
                            : 'Rappel de prise : prévu à ' . $dueTime->format('H:i'),
                        'url' => route('intakes.index'),
                    ]);
                }
            } catch (\Throwable $e) {
                // Ignorer si la structure diffère
            }
        }

        if (class_exists(\App\Models\Medication::class)) {
            try {
                $lowStockMeds = \App\Models\Medication::where('user_id', $user->id)
                    ->whereColumn('stock_quantity', '<=', 'stock_alert_threshold')
                    ->orderBy('stock_quantity')
                    ->get();

                foreach ($lowStockMeds as $med) {
                    $stockQty = (int) ($med->stock_quantity ?? 0);
                    $topbarNotifications->push([
                        'id' => 'stock-' . $med->id . '-' . $stockQty,
                        'type' => 'stock',
                        'tag' => 'Stock',
                        'title' => $med->name,
                        'desc' => $stockQty <= 0
                            ? 'Stock épuisé (0 restant)'
                            : 'Stock faible (' . $stockQty . ' restant(s))',
                        'url' => route('medications.index'),
                    ]);
                }
            } catch (\Throwable $e) {
                // Ignorer si la structure diffère
            }
        }
    }

    $topbarNotifCount = $topbarNotifications->count();
@endphp

<div class="app-layout">
    <aside class="sidebar">
        <div class="brand-box">
            <a href="{{ route('dashboard') }}" class="brand-logo">
                <img src="{{ asset('images/dawacare-logo.PNG') }}" alt="DawaCare Logo">
            </a>
            <div class="logo">DawaCare</div>
        </div>

        <div class="menu-section-title">Menu principal</div>
        <ul class="sidebar-menu">
            <li>
                <a href="{{ route('dashboard') }}"
                   class="sidebar-link {{ request()->routeIs('dashboard') ? 'is-active' : '' }}">
                    <span>Tableau de bord</span>
                </a>
            </li>
            <li>
                <a href="{{ route('medications.index') }}"
                   class="sidebar-link {{ request()->routeIs('medications.*') ? 'is-active' : '' }}">
                    <span>Mes médicaments</span>
                </a>
            </li>
            <li>
                <a href="{{ route('schedules.index') }}"
                   class="sidebar-link {{ request()->routeIs('schedules.*') ? 'is-active' : '' }}">
                    <span>Planning des prises</span>
                </a>
            </li>
            <li>
                <a href="{{ route('intakes.index') }}"
                   class="sidebar-link {{ request()->routeIs('intakes.*') ? 'is-active' : '' }}">
                    <span>Suivi des prises</span>
                </a>
            </li>
            <li>
                <a href="{{ route('intakes.history') }}"
                   class="sidebar-link {{ request()->routeIs('intakes.history') ? 'is-active' : '' }}">
                    <span>Historique</span>
                </a>
            </li>
        </ul>

        <div class="menu-section-title">Autres services</div>
        <ul class="sidebar-menu">
            <li>
                <a href="{{ route('statistics.index') }}"
                   class="sidebar-link {{ request()->routeIs('statistics.*') ? 'is-active' : '' }}">
                    <span>Statistiques</span>
                </a>
            </li>
        </ul>

        <div class="logout-box">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn-logout">
                    Déconnexion
                </button>
            </form>
        </div>
    </aside>

    <div class="main-wrapper">
        <header class="topbar">
            <span class="topbar-title">@yield('topbar_title', 'Mon espace personnel')</span>

            <div class="topbar-actions">
                <div class="notif-dropdown-wrapper"
                     id="topbarNotifWrapper"
                     data-notif-count="{{ $topbarNotifCount }}"
                     data-user-key="{{ auth()->id() ?? 'guest' }}">
                    <button type="button"
                            class="notif-bell-btn"
                            id="topbarNotifBtn"
                            aria-label="Notifications"
                            aria-expanded="false">
                        <svg width="19" height="19" viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="2.1"
                             stroke-linecap="round" stroke-linejoin="round">
                            <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
                            <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
                        </svg>
                        @if($topbarNotifCount > 0)
                            <span class="notif-badge" id="topbarNotifBadge">{{ $topbarNotifCount }}</span>
                        @endif
                    </button>

                    <div class="notif-panel" id="topbarNotifPanel">
                        <div class="notif-panel-header">
                            <span class="notif-panel-title">Notifications</span>
                            <span class="notif-panel-sub">{{ $topbarNotifCount }}</span>
                        </div>

                        <div class="notif-list">
                            @forelse($topbarNotifications as $notif)
                                <a href="{{ $notif['url'] }}"
                                   class="notif-item"
                                   data-notif-id="{{ $notif['id'] }}">
                                    <span class="notif-unread-dot" aria-hidden="true"></span>
                                    <div class="notif-item-content">
                                        <div class="notif-item-top">
                                            <span class="notif-item-title">{{ $notif['title'] }}</span>
                                            <span class="notif-tag {{ $notif['type'] }}">{{ $notif['tag'] }}</span>
                                        </div>
                                        <span class="notif-item-desc">{{ $notif['desc'] }}</span>
                                    </div>
                                </a>
                            @empty
                                <div class="notif-empty">
                                    Aucune notification pour le moment.
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>

                <a href="{{ route('profile.edit') }}" class="user-badge">
                    {{ auth()->user()->name }}
                </a>
            </div>
        </header>

        <main class="content-area">
            @yield('content')
        </main>

    </div>
</div>
 <footer>
            © 2026 DawaCare - Tous droits réservés
        </footer>

<script>
    (function () {
        const wrapper = document.getElementById('topbarNotifWrapper');
        const btn = document.getElementById('topbarNotifBtn');
        const panel = document.getElementById('topbarNotifPanel');
        const badge = document.getElementById('topbarNotifBadge');

        if (!wrapper || !btn || !panel) {
            return;
        }

        const currentCount = parseInt(wrapper.dataset.notifCount || '0', 10);
        const userKey = wrapper.dataset.userKey || 'guest';
        const seenCountKey = 'dawacare-seen-notif-count-' + userKey;
        const openedItemsKey = 'dawacare-opened-notif-items-' + userKey;

        function getOpenedItems() {
            try {
                const raw = sessionStorage.getItem(openedItemsKey);
                const parsed = raw ? JSON.parse(raw) : [];
                return Array.isArray(parsed) ? parsed : [];
            } catch (e) {
                return [];
            }
        }

        function markItemAsOpened(notifId) {
            if (!notifId) {
                return;
            }
            const opened = getOpenedItems();
            if (!opened.includes(notifId)) {
                opened.push(notifId);
                sessionStorage.setItem(openedItemsKey, JSON.stringify(opened));
            }
        }

        function syncOpenedDots() {
            const opened = getOpenedItems();
            panel.querySelectorAll('.notif-item').forEach(function (item) {
                const id = item.dataset.notifId;
                if (id && opened.includes(id)) {
                    item.classList.add('is-opened');
                }
            });
        }

        function syncBadgeVisibility() {
            if (!badge || currentCount <= 0) {
                return;
            }
            const seenCount = parseInt(sessionStorage.getItem(seenCountKey) || '0', 10);
            if (currentCount <= seenCount) {
                badge.classList.add('is-hidden');
            } else {
                badge.classList.remove('is-hidden');
            }
        }

        function hideBadgeOnOpen() {
            if (currentCount > 0) {
                sessionStorage.setItem(seenCountKey, String(currentCount));
            }
            if (badge) {
                badge.classList.add('is-hidden');
            }
        }

        syncOpenedDots();
        syncBadgeVisibility();

        btn.addEventListener('click', function (event) {
            event.stopPropagation();
            const isOpen = panel.classList.toggle('is-open');
            btn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            if (isOpen) {
                hideBadgeOnOpen();
            }
        });

        panel.querySelectorAll('.notif-item').forEach(function (item) {
            item.addEventListener('click', function () {
                markItemAsOpened(item.dataset.notifId);
                item.classList.add('is-opened');
            });
        });

        document.addEventListener('click', function (event) {
            if (!wrapper.contains(event.target)) {
                panel.classList.remove('is-open');
                btn.setAttribute('aria-expanded', 'false');
            }
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                panel.classList.remove('is-open');
                btn.setAttribute('aria-expanded', 'false');
            }
        });
    })();
</script>

@yield('scripts')
</body>
</html>