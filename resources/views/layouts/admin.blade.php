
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
            width: 215px;
            flex-shrink: 0;
            min-height: 100vh;
            padding: 22px 13px;
            background: var(--primary-dark);
            color: #fff;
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
            background: #E62434;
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
            color: #C0C5CD;
            font-size: 10px;
        }

        .logout-form {
            margin-left: 9px;
        }

        .logout-button {
            padding: 9px 13px;
            border: 1px solid #d4dfdc;
            border-radius: 8px;
            background: #fff;
            color: var(--text);
            cursor: pointer;
            font-size: 12px;
        }

        .logout-button:hover {
            background: #f3f7f6;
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
                alt="Taka Studio"
            >

            <div>
                <div class="brand-name">SIM-Sanggar</div>
                <div class="brand-subtitle">Taka Studio</div>
            </div>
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

            <span class="nav-link disabled">
                <span class="nav-icon">▥</span>
                Laporan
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
                <h1>@yield('page-heading', 'Dashboard')</h1>
                <p>@yield('page-description', 'Sistem Informasi Manajemen Sanggar Senam')</p>
            </div>

            <div class="user-area">

                <div class="user-avatar">
                    {{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
                </div>

                <div class="user-details">
                    <strong>{{ auth()->user()->name }}</strong>
                    <span>{{ auth()->user()->role?->name ?? 'Pengguna' }}</span>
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
