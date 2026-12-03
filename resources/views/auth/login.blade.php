
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | SIM-Sanggar Taka Studio</title>

    <style>
        :root {
            --primary: #8A0014;
            --primary-hover: #E62434;
            --background: #160F12;
            --text: #241A1D;
            --muted: #6B6670;
            --border: #C0C5CD;
            --accent: #E62434;
        }

        * {
            box-sizing: border-box;
        }
        [hidden] {
            display: none !important;
        }

        body {
            margin: 0;
            min-height: 100vh;
            min-height: 100svh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            position: relative;
            overflow-x: hidden;
            overflow-y: auto;
            background: var(--background);
            color: var(--text);
            font-family: Inter, Arial, sans-serif;
        }

        /* Ornamen latar */
        .decoration {
            position: fixed;
            pointer-events: none;
            z-index: 0;
        }

        .circle-left {
            width: 500px;
            height: 500px;
            top: -155px;
            left: -195px;
            border-radius: 50%;
            background: #8A0014;
        }

        .circle-right {
            width: 290px;
            height: 290px;
            right: -80px;
            bottom: -155px;
            border-radius: 50%;
            border: 12px solid #C0C5CD;
        }

        .ring {
            width: 128px;
            height: 154px;
            top: 11%;
            right: 14%;
            border: 12px solid #C0C5CD;
            border-radius: 50%;
        }

        /* Kartu login */
        .login-container {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 430px;
            padding: 40px 38px;
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 18px 45px rgba(0, 0, 0, 0.27);
        }

        .brand {
            text-align: center;
            margin-bottom: 32px;
        }

        .brand-logo {
            display: block;
            width: 82px;
            height: 94px;
            margin: 0 auto 16px;
            object-fit: contain;
            background: #fff;
            border-radius: 10px;
        }

        .logo-fallback {
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--primary);
            color: #FFFFFF;
            font-size: 20px;
            font-weight: 800;
            border-radius: 13px;
        }

        .brand h1 {
            margin: 0 0 7px;
            font-size: 24px;
            font-weight: 800;
            letter-spacing: -0.5px;
        }

        .brand p {
            margin: 0;
            color: var(--muted);
            font-size: 12px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 9px;
            font-size: 12px;
            font-weight: 700;
            color: #46535a;
        }

        .form-control {
            display: block;
            width: 100%;
            height: 48px;
            padding: 0 14px;
            border: 1px solid var(--border);
            border-radius: 10px;
            outline: none;
            background: #fff;
            color: var(--text);
            font-size: 13px;
            transition: border-color .2s, box-shadow .2s;
        }

        .form-control::placeholder {
            color: #9aa4a9;
        }

        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(138, 0, 20, .12);
        }

        .password-field {
            position: relative;
        }

        .password-input {
            padding-right: 46px;
        }

        .password-toggle {
            position: absolute;
            top: 50%;
            right: 6px;
            transform: translateY(-50%);
            width: 36px;
            height: 36px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0;
            border: 0;
            border-radius: 8px;
            background: transparent;
            color: var(--muted);
            cursor: pointer;
            transition: color .2s, background-color .2s;
        }

        .password-toggle:hover {
            color: var(--primary);
            background: rgba(138, 0, 20, .07);
        }

        .password-toggle:focus-visible {
            outline: 2px solid rgba(138, 0, 20, .35);
            outline-offset: 2px;
            color: var(--primary);
        }

        .password-toggle svg {
            width: 18px;
            height: 18px;
            display: block;
        }

        .error-alert {
            display: flex;
            gap: 9px;
            align-items: flex-start;
            margin: 2px 0 14px;
            padding: 12px;
            border: 1px dashed #e9b9b9;
            border-radius: 11px;
            background: #fff0f0;
            color: #994747;
            font-size: 11px;
            line-height: 1.5;
        }

        .error-icon {
            font-size: 15px;
            flex-shrink: 0;
        }

        .login-button {
            width: 100%;
            height: 52px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            border: 0;
            border-radius: 10px;
            background: var(--primary);
            color: #FFFFFF;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            transition: background .2s;
        }

        .login-button:hover {
            background: var(--primary-hover);
        }

        .login-button:focus-visible {
            outline: 3px solid rgba(230, 36, 52, .3);
            outline-offset: 3px;
        }

        @media (max-width: 600px) {
        body {
            padding: 18px;
        }

        .circle-left {
            width: 350px;
            height: 350px;
            top: -170px;
            left: -185px;
        }

        .ring {
            width: 75px;
            height: 95px;
            top: 6%;
            right: 7%;
            border-width: 9px;
        }

        .circle-right {
            width: 200px;
            height: 200px;
            right: -100px;
            bottom: -110px;
        }

        .login-container {
            width: 100%;
            max-width: 390px;
            padding: 30px 24px;
        }
    }
    </style>
</head>

<body>

    <div class="decoration circle-left"></div>
    <div class="decoration ring"></div>
    <div class="decoration circle-right"></div>

    <main class="login-container">

        <div class="brand">

            <!-- Ganti file logo di public/images untuk mengubah logo -->
            <img
                src="{{ asset('images/logo-taka-studio.jpg') }}"
                alt="Logo Taka Studio"
                class="brand-logo"
                onerror="this.hidden=true; this.nextElementSibling.hidden=false;"
            >

            <!-- Tampil otomatis jika file logo belum tersedia -->
            <div
                class="brand-logo logo-fallback"
                hidden
                aria-hidden="true"
            >
                TS
            </div>

            <h1>SIM-Sanggar</h1>
            <p>Sanggar Senam Taka Studio</p>

        </div>

        <form method="POST" action="{{ route('login.store') }}">
            @csrf

            <div class="form-group">
                <label for="username">Username</label>

                <input
                    type="text"
                    id="username"
                    name="username"
                    class="form-control"
                    value="{{ old('username') }}"
                    placeholder="Masukkan username"
                    autocomplete="username"
                    required
                    autofocus
                >
            </div>

            <div class="form-group">
                <label for="password">Kata sandi</label>

                <div class="password-field">
                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="form-control password-input"
                        placeholder="Masukkan kata sandi"
                        autocomplete="current-password"
                        required
                    >

                    <button
                        type="button"
                        id="toggle-password"
                        class="password-toggle"
                        aria-label="Tampilkan kata sandi"
                        aria-pressed="false"
                        aria-controls="password"
                    >
                        <svg
                            class="icon-eye-closed"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            aria-hidden="true"
                        >
                            <path d="M17.94 17.94A10.94 10.94 0 0 1 12 20C7 20 2.73 16.89 1 12c.74-2.1 2.02-3.96 3.68-5.38" />
                            <path d="M9.9 4.24A10.94 10.94 0 0 1 12 4c5 0 9.27 3.11 11 8a11.05 11.05 0 0 1-2.16 3.19" />
                            <path d="M14.12 14.12a3 3 0 1 1-4.24-4.24" />
                            <line x1="1" y1="1" x2="23" y2="23" />
                        </svg>

                        <svg
                            class="icon-eye-open"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            aria-hidden="true"
                            hidden
                        >
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8S1 12 1 12z" />
                            <circle cx="12" cy="12" r="3" />
                        </svg>
                    </button>
                </div>
            </div>

            @if ($errors->any())
                <div class="error-alert" role="alert">
                    <span class="error-icon">⚠</span>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            <button type="submit" class="login-button">
                <span aria-hidden="true">↪</span>
                Masuk
            </button>

        </form>

    </main>

    <script>
        (function () {
            var passwordInput = document.getElementById('password');
            var toggleButton = document.getElementById('toggle-password');

            if (!passwordInput || !toggleButton) {
                return;
            }

            var eyeClosed = toggleButton.querySelector('.icon-eye-closed');
            var eyeOpen = toggleButton.querySelector('.icon-eye-open');

            toggleButton.addEventListener('click', function () {
                var isHidden = passwordInput.type === 'password';
                passwordInput.type = isHidden ? 'text' : 'password';

                toggleButton.setAttribute('aria-pressed', isHidden ? 'true' : 'false');
                toggleButton.setAttribute(
                    'aria-label',
                    isHidden ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'
                );

                if (eyeClosed && eyeOpen) {
                    eyeClosed.toggleAttribute('hidden', isHidden);
                    eyeOpen.toggleAttribute('hidden', !isHidden);
                }
            });
        })();
    </script>

</body>
</html>
