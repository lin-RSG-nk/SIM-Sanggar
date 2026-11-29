
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SIM-Sanggar') | Taka Studio</title>

    <style>
        :root {
            --primary: #8A0014;
            --primary-dark: #160F12;
            --primary-hover: #E62434;
            --surface: #FFFFFF;
            --background: #F8FAFC;
            --text: #241A1D;
            --muted: #6B6670;
            --border: #C0C5CD;
            --success: #d9f3e8;
            --danger: #b84a4a;
            --warning: #fff3d9;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--background);
            color: var(--text);
            font-family: Inter, Arial, sans-serif;
            font-size: 14px;
        }

        button, input, textarea {
            font: inherit;
        }

        .app-shell {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 215px;
            height: 100vh;
            height: 100dvh;
            overflow-y: auto;
            padding: 22px 13px;
            background: var(--primary-dark);
            color: #fff;
            z-index: 20;
        }

        .sidebar-header {
            margin-bottom: 20px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 0 5px;
            margin-bottom: 0;
        }

        .brand img {
            width: 38px;
            height: 43px;
            object-fit: contain;
            padding: 2px;
            border-radius: 8px;
            background: #fff;
        }

        .brand-name {
            font-size: 14px;
            font-weight: 800;
        }

        .brand-subtitle {
            margin-top: 4px;
            color: #C0C5CD;
            font-size: 10px;
        }

        .menu-label {
            padding: 0 8px;
            margin-bottom: 12px;
            color: #C0C5CD;
            font-size: 9px;
            letter-spacing: 1.4px;
        }

        .sidebar-nav {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            min-height: 42px;
            padding: 10px 12px;
            border-radius: 10px;
            color: #F8FAFC;
            font-size: 12px;
            text-decoration: none;
            transition: background .2s;
        }

        .nav-link:hover:not(.disabled) {
            background: rgba(255,255,255,.09);
        }

        .nav-link.active {
            border-left: 3px solid #E62434;
            background: var(--primary);
            font-weight: 700;
        }

        .nav-link.disabled {
            color: #9BA1AA;
            opacity: .65;
            cursor: not-allowed;
        }

        .nav-icon {
            width: 19px;
            text-align: center;
            font-size: 17px;
        }

        /* Area utama */
        .main-area {
            flex: 1;
            min-width: 0;
            margin-left: 215px;
            padding: 25px 27px 35px;
        }

        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: #160F12;
            color: #FFFFFF;
            padding: 16px 18px;
            border-radius: 14px;
            gap: 15px;
            margin-bottom: 28px;
        }

        .page-heading h1 {
            color: #FFFFFF;
            margin: 0 0 7px;
            font-size: 23px;
            font-weight: 800;
            letter-spacing: -.5px;
        }

        .page-heading p {
            margin: 0;
            color: #C0C5CD;
            font-size: 12px;
        }

        /* ── Sidebar: identitas pengguna ── */
        .sidebar-user {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 8px;
            margin-bottom: 18px;
            border-top: 1px solid rgba(255,255,255,.10);
            border-bottom: 1px solid rgba(255,255,255,.10);
        }

        .sidebar-user-avatar {
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: #E62434;
            color: #fff;
            font-size: 13px;
            font-weight: 800;
        }

        .sidebar-user-info {
            flex: 1;
            min-width: 0;
        }

        .sidebar-user-info strong {
            display: block;
            font-size: 11px;
            font-weight: 700;
            color: #fff;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .sidebar-user-info span {
            display: block;
            margin-top: 2px;
            font-size: 9px;
            color: #C0C5CD;
            letter-spacing: .5px;
        }

        .sidebar-logout {
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 28px;
            height: 28px;
            border: 1px solid rgba(255,255,255,.22);
            border-radius: 7px;
            background: transparent;
            color: #C0C5CD;
            cursor: pointer;
            font-size: 14px;
            transition: background .2s, color .2s;
        }

        .sidebar-logout:hover {
            background: rgba(230,36,52,.25);
            color: #fff;
            border-color: rgba(230,36,52,.5);
        }

        /* ── Mobile: user chip di header brand ── */
        .mobile-user-chip {
            display: none; /* muncul hanya di mobile */
            align-items: center;
            gap: 8px;
            flex-shrink: 0;
        }

        .mobile-user-chip .chip-avatar {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: #E62434;
            color: #fff;
            font-size: 12px;
            font-weight: 800;
        }

        .mobile-user-chip .chip-role {
            font-size: 11px;
            font-weight: 600;
            color: #C0C5CD;
            white-space: nowrap;
        }

        .mobile-user-chip .chip-logout {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 28px;
            height: 28px;
            border: 1px solid rgba(255,255,255,.22);
            border-radius: 7px;
            background: transparent;
            color: #C0C5CD;
            cursor: pointer;
            font-size: 14px;
            transition: background .2s;
        }

        .mobile-user-chip .chip-logout:hover {
            background: rgba(230,36,52,.25);
            color: #fff;
        }

        /* Konten */
        .content {
            width: 100%;
        }

        .content-toolbar {
            margin-bottom: 16px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            min-height: 38px;
            padding: 9px 15px;
            border: 1px solid transparent;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
        }

        .btn-primary {
            background: var(--primary);
            color: #fff;
        }

        .btn-primary:hover {
            background: var(--primary-hover);
        }

        .btn-outline {
            border-color: #C0C5CD;
            background: #FFFFFF;
            color: var(--text);
        }

        .btn-outline:hover {
            background: #f5f8f7;
        }

        .btn-danger {
            border-color: #f0d1d1;
            background: #fff;
            color: var(--danger);
        }

        .btn-success {
            border-color: #ccebdc;
            background: #effaf4;
            color: #16734f;
        }

        .panel {
            border: 1px solid #E2E5EA;
            border-radius: 15px;
            background: var(--surface);
            box-shadow: 0 5px 18px rgba(22, 15, 18, .055);
        }

        .alert {
            margin-bottom: 18px;
            padding: 12px 15px;
            border: 1px solid;
            border-radius: 9px;
            font-size: 12px;
        }

        .alert-success {
            border-color: #bde5cf;
            background: #e9f8ef;
            color: #176b48;
        }

        .alert-error {
            border-color: #efcaca;
            background: #fff0f0;
            color: #9e4242;
        }

        @media (max-width: 850px) {
            .app-shell {
                display: block;
            }

            .sidebar {
                position: static;
                width: 100%;
                height: auto;
                min-height: auto;
                overflow-y: visible;
                padding: 14px;
            }

            .sidebar-header {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 10px;
                margin-bottom: 12px;
            }

            .brand {
                min-width: 0;
                padding: 0;
            }

            .mobile-user-chip {
                display: flex;
            }

            .sidebar-user {
                display: none;
            }

            .menu-label {
                display: none;
            }

            .sidebar-nav {
                flex-direction: row;
                overflow-x: auto;
                max-width: 100%;
            }

            .nav-link {
                flex-shrink: 0;
            }

            .main-area {
                margin-left: 0;
                padding: 20px 15px;
            }
        }

        @media (max-width: 560px) {
            .topbar {
                padding: 12px 14px;
            }

            .page-heading h1 {
                font-size: 18px;
                line-height: 1.25;
                margin-bottom: 4px;
            }

            .page-heading p {
                font-size: 11px;
                line-height: 1.35;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

<div class="app-shell">

    <aside class="sidebar">

        <div class="sidebar-header">
            <div class="brand">
                <img
                    src="{{ asset('images/logo-taka-studio.jpg') }}?v={{ @filemtime(public_path('images/logo-taka-studio.jpg')) ?: '1' }}"
                    alt="Taka Studio"
                    width="38"
                    height="43"
                    loading="eager"
                    decoding="sync"
                    fetchpriority="high"
                >

                <div>
                    <div class="brand-name">SIM-Sanggar</div>
                    <div class="brand-subtitle">Taka Studio</div>
                </div>
            </div>

            <div class="mobile-user-chip">
                <div class="chip-avatar">
                    {{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
                </div>

                <span class="chip-role">{{ auth()->user()->role?->name ?? 'Pengguna' }}</span>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="chip-logout" title="Logout" aria-label="Logout">
                        ↪
                    </button>
                </form>
            </div>
        </div>

        <div class="sidebar-user">
            <div class="sidebar-user-avatar">
                {{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
            </div>

            <div class="sidebar-user-info">
                <strong>{{ auth()->user()->name }}</strong>
                <span>{{ auth()->user()->role?->name ?? 'Pengguna' }}</span>
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="sidebar-logout" title="Logout" aria-label="Logout">
                    ↪
                </button>
            </form>
        </div>

        <div class="menu-label">MENU ADMINISTRATOR</div>

        <nav class="sidebar-nav">

            <a
                href="{{ route('admin.users.index') }}"
                class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}"
            >
                <span class="nav-icon">♙</span>
                Pengguna
            </a>

            <a
                href="{{ route('admin.classes.index') }}"
                class="nav-link {{ request()->routeIs('admin.classes.*') ? 'active' : '' }}"
            >
                <span class="nav-icon">▱</span>
                Kelas Senam
            </a>

            <a
                href="{{ route('admin.instructors.index') }}"
                class="nav-link {{ request()->routeIs('admin.instructors.*') ? 'active' : '' }}"
            >
                <span class="nav-icon">♧</span>
                Instruktur
            </a>

            <a
                href="{{ route('admin.packages.index') }}"
                class="nav-link {{ request()->routeIs('admin.packages.*') ? 'active' : '' }}"
            >
                <span class="nav-icon">▣</span>
                Paket Membership
            </a>

            <a
                href="{{ route('admin.rates.index') }}"
                class="nav-link {{ request()->routeIs('admin.rates.*') ? 'active' : '' }}"
            >
                <span class="nav-icon">▤</span>
                Tarif Pay-Per-Class
            </a>

            <a
                href="{{ route('admin.schedules.index') }}"
                class="nav-link {{ request()->routeIs('admin.schedules.*') ? 'active' : '' }}"
            >
                <span class="nav-icon">▦</span>
                Jadwal Kelas
            </a>

            <a
                href="{{ route('admin.members.index') }}"
                class="nav-link {{ request()->routeIs('admin.members.*') ? 'active' : '' }}"
            >
                <span class="nav-icon">♙</span>
                Data Member
            </a>

            <a
                href="{{ route('admin.compensation-rules.index') }}"
                class="nav-link {{ request()->routeIs('admin.compensation-rules.*') ? 'active' : '' }}"
            >
                <span class="nav-icon">◷</span>
                Aturan Honor
            </a>

            <a
                href="{{ route('profile.show') }}"
                class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}"
            >
                <span class="nav-icon">⚙</span>
                Profil
            </a>

        </nav>

    </aside>

    <main class="main-area">

        <header class="topbar">

            <div class="page-heading">
                <h1>@yield('page-heading', 'Dashboard')</h1>
                <p>@yield('page-description', 'Sistem Informasi Manajemen Sanggar Senam')</p>
            </div>

        </header>

        <section class="content">
            @yield('content')
        </section>

    </main>

</div>

<script>
    (function () {
        function syncMobileNavPosition() {
            if (!window.matchMedia('(max-width: 850px)').matches) {
                return;
            }

            var nav = document.querySelector('.sidebar-nav');
            if (!nav || nav.scrollWidth <= nav.clientWidth) {
                return;
            }

            var active = nav.querySelector('.nav-link.active');
            if (!active) {
                return;
            }

            var navRect = nav.getBoundingClientRect();
            var itemRect = active.getBoundingClientRect();

            if (itemRect.left >= navRect.left && itemRect.right <= navRect.right) {
                return;
            }

            var maxScroll = nav.scrollWidth - nav.clientWidth;
            var centered = nav.scrollLeft + (itemRect.left - navRect.left) - ((navRect.width - itemRect.width) / 2);
            nav.scrollLeft = Math.max(0, Math.min(maxScroll, centered));
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', function () {
                window.requestAnimationFrame(syncMobileNavPosition);
            });
        } else {
            window.requestAnimationFrame(syncMobileNavPosition);
        }
    })();
</script>

@stack('scripts')

</body>
</html>
