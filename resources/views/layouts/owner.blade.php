<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard Owner') | Taka Studio</title>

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

        button {
            font: inherit;
        }

        .app-shell {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            width: 215px;
            flex-shrink: 0;
            min-height: 100vh;
            padding: 22px 13px;
            background: var(--primary-dark);
            color: #FFFFFF;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 0 5px;
            margin-bottom: 38px;
        }

        .brand img {
            width: 38px;
            height: 43px;
            object-fit: contain;
            padding: 2px;
            border-radius: 8px;
            background: #FFFFFF;
        }

        .brand-name {
            font-size: 14px;
            font-weight: 800;
        }

        .brand-subtitle {
            margin-top: 4px;
            color: var(--border);
            font-size: 10px;
        }

        .menu-label {
            padding: 0 8px;
            margin-bottom: 12px;
            color: var(--border);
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
            color: var(--background);
            font-size: 12px;
            text-decoration: none;
            transition: background .2s;
        }

        .nav-link:hover:not(.disabled) {
            background: rgba(255, 255, 255, .09);
        }

        .nav-link.active {
            border-left: 3px solid var(--primary-hover);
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
            padding: 25px 27px 35px;
        }

        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: var(--primary-dark);
            color: #FFFFFF;
            padding: 16px 18px;
            border-radius: 14px;
            gap: 15px;
            margin-bottom: 24px;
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
            color: var(--border);
            font-size: 12px;
        }

        .user-area {
            display: flex;
            align-items: center;
            gap: 11px;
        }

        .user-avatar {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: var(--primary-hover);
            color: #FFFFFF;
            font-weight: 800;
        }

        .user-details strong {
            display: block;
            font-size: 12px;
        }

        .user-details span {
            display: block;
            margin-top: 4px;
            color: var(--border);
            font-size: 10px;
        }

        .logout-form {
            margin-left: 9px;
        }

        .logout-button {
            padding: 9px 13px;
            border: 1px solid var(--border);
            border-radius: 8px;
            background: #FFFFFF;
            color: var(--text);
            cursor: pointer;
            font-size: 12px;
        }

        .logout-button:hover {
            background: var(--background);
        }

        .content {
            width: 100%;
        }

        .panel {
            border: 1px solid #E2E5EA;
            border-radius: 15px;
            background: var(--surface);
            box-shadow: 0 5px 18px rgba(22, 15, 18, .055);
        }

        @media (max-width: 850px) {
            .app-shell {
                display: block;
            }

            .sidebar {
                width: 100%;
                min-height: auto;
                padding: 14px;
            }

            .brand {
                margin-bottom: 18px;
            }

            .menu-label {
                display: none;
            }

            .sidebar-nav {
                flex-direction: row;
                overflow-x: auto;
            }

            .nav-link {
                flex-shrink: 0;
            }

            .main-area {
                padding: 20px 15px;
            }
        }

        @media (max-width: 560px) {
            .topbar {
                align-items: flex-start;
                flex-direction: column;
            }

            .user-area {
                width: 100%;
                flex-wrap: wrap;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

<div class="app-shell">

    <aside class="sidebar">

        <div class="brand">
            <img
                src="{{ asset('images/logo-taka-studio.jpg') }}"
                alt="Logo Taka Studio"
            >

            <div>
                <div class="brand-name">SIM-Sanggar</div>
                <div class="brand-subtitle">Taka Studio</div>
            </div>
        </div>

        <div class="menu-label">MENU OWNER</div>

        <nav class="sidebar-nav">

            <a
                href="{{ route('owner.dashboard') }}"
                class="nav-link {{ request()->routeIs('owner.dashboard') ? 'active' : '' }}"
            >
                <span class="nav-icon">◈</span>
                Dashboard
            </a>

            <a
                href="{{ route('owner.reports.index') }}"
                class="nav-link {{ request()->routeIs('owner.reports.*') ? 'active' : '' }}"
            >
                <span class="nav-icon">▥</span>
                Laporan
            </a>

            <span
                class="nav-link disabled"
                title="Perhitungan honor instruktur masih menunggu finalisasi kebijakan kompensasi"
                aria-disabled="true"
            >
                <span class="nav-icon">◷</span>
                <span>
                    Honor Instruktur
                    <small style="display:block;font-size:9px;color:#9BA1AA;font-weight:400;margin-top:2px;">
                        Menunggu kebijakan kompensasi
                    </small>
                </span>
            </span>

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
                <h1>@yield('page-heading', 'Dashboard Owner')</h1>
                <p>@yield('page-description', 'Ringkasan Operasional Sanggar Senam Taka Studio')</p>
            </div>

            <div class="user-area">

                <div class="user-avatar">
                    {{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
                </div>

                <div class="user-details">
                    <strong>{{ auth()->user()->name }}</strong>
                    <span>{{ auth()->user()->role?->name ?? 'Owner' }}</span>
                </div>

                <form
                    class="logout-form"
                    method="POST"
                    action="{{ route('logout') }}"
                >
                    @csrf

                    <button type="submit" class="logout-button">
                        ↪ Logout
                    </button>
                </form>

            </div>

        </header>

        <section class="content">
            @yield('content')
        </section>

    </main>

</div>

@stack('scripts')

</body>
</html>
