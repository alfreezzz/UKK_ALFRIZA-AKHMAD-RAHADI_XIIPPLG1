<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>SIPdPGK — Sistem Informasi Pengelolaan dan Pencatatan Gaji Karyawan</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600|plus-jakarta-sans:400,500,600,700" rel="stylesheet" />

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif

        <style>
            :root {
                --accent: #2563eb;
                --accent-light: #eff6ff;
                --text-main: #111827;
                --text-muted: #6b7280;
                --border: #e5e7eb;
                --bg: #f9fafb;
                --card: #ffffff;
            }

            @media (prefers-color-scheme: dark) {
                :root {
                    --accent: #3b82f6;
                    --accent-light: #1e3a5f;
                    --text-main: #f3f4f6;
                    --text-muted: #9ca3af;
                    --border: #374151;
                    --bg: #111827;
                    --card: #1f2937;
                }
            }

            * { box-sizing: border-box; margin: 0; padding: 0; }

            body {
                font-family: 'Plus Jakarta Sans', sans-serif;
                background-color: var(--bg);
                color: var(--text-main);
                min-height: 100vh;
                display: flex;
                flex-direction: column;
            }

            /* Nav */
            .nav {
                display: flex;
                align-items: center;
                justify-content: space-between;
                padding: 1.25rem 2rem;
                border-bottom: 1px solid var(--border);
                background: var(--card);
            }

            .nav-brand {
                font-family: 'Instrument Sans', sans-serif;
                font-weight: 600;
                font-size: 1rem;
                color: var(--text-main);
                letter-spacing: -0.02em;
                display: flex;
                align-items: center;
                gap: 0.5rem;
            }

            .nav-brand-dot {
                width: 8px;
                height: 8px;
                background: var(--accent);
                border-radius: 50%;
            }

            .nav-actions {
                display: flex;
                gap: 0.75rem;
                align-items: center;
            }

            .btn-ghost {
                padding: 0.45rem 1.1rem;
                border: 1px solid var(--border);
                border-radius: 6px;
                font-size: 0.875rem;
                font-weight: 500;
                color: var(--text-main);
                text-decoration: none;
                transition: border-color 0.15s, background 0.15s;
                background: transparent;
            }

            .btn-ghost:hover {
                border-color: var(--accent);
                color: var(--accent);
            }

            .btn-primary {
                padding: 0.45rem 1.1rem;
                background: var(--accent);
                border: 1px solid var(--accent);
                border-radius: 6px;
                font-size: 0.875rem;
                font-weight: 500;
                color: #fff;
                text-decoration: none;
                transition: opacity 0.15s;
            }

            .btn-primary:hover { opacity: 0.88; }

            /* Hero */
            .hero {
                flex: 1;
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                text-align: center;
                padding: 5rem 1.5rem 4rem;
            }

            .hero-badge {
                display: inline-flex;
                align-items: center;
                gap: 0.4rem;
                padding: 0.3rem 0.85rem;
                background: var(--accent-light);
                color: var(--accent);
                border-radius: 99px;
                font-size: 0.78rem;
                font-weight: 600;
                letter-spacing: 0.04em;
                text-transform: uppercase;
                margin-bottom: 1.75rem;
            }

            .hero-title {
                font-family: 'Instrument Sans', sans-serif;
                font-size: clamp(1.8rem, 5vw, 3rem);
                font-weight: 600;
                letter-spacing: -0.03em;
                line-height: 1.2;
                color: var(--text-main);
                max-width: 640px;
                margin-bottom: 1.1rem;
            }

            .hero-title span {
                color: var(--accent);
            }

            .hero-sub {
                font-size: 1rem;
                color: var(--text-muted);
                max-width: 420px;
                line-height: 1.65;
                margin-bottom: 2.5rem;
            }

            .hero-cta {
                display: flex;
                gap: 0.75rem;
                flex-wrap: wrap;
                justify-content: center;
            }

            .btn-cta {
                padding: 0.7rem 1.75rem;
                background: var(--accent);
                color: #fff;
                border-radius: 8px;
                font-size: 0.9rem;
                font-weight: 600;
                text-decoration: none;
                transition: opacity 0.15s, transform 0.15s;
                display: inline-flex;
                align-items: center;
                gap: 0.4rem;
            }

            .btn-cta:hover {
                opacity: 0.88;
                transform: translateY(-1px);
            }

            /* Feature cards */
            .features {
                display: flex;
                gap: 1rem;
                justify-content: center;
                flex-wrap: wrap;
                padding: 0 1.5rem 4rem;
                max-width: 860px;
                margin: 0 auto;
                width: 100%;
            }

            .feature-card {
                background: var(--card);
                border: 1px solid var(--border);
                border-radius: 10px;
                padding: 1.25rem 1.5rem;
                flex: 1;
                min-width: 200px;
                max-width: 260px;
                text-align: left;
            }

            .feature-icon {
                width: 36px;
                height: 36px;
                background: var(--accent-light);
                border-radius: 8px;
                display: flex;
                align-items: center;
                justify-content: center;
                margin-bottom: 0.85rem;
            }

            .feature-icon svg {
                width: 18px;
                height: 18px;
                stroke: var(--accent);
            }

            .feature-title {
                font-size: 0.875rem;
                font-weight: 600;
                color: var(--text-main);
                margin-bottom: 0.3rem;
            }

            .feature-desc {
                font-size: 0.8rem;
                color: var(--text-muted);
                line-height: 1.55;
            }

            /* Footer */
            .footer {
                padding: 1.25rem 2rem;
                border-top: 1px solid var(--border);
                text-align: center;
                font-size: 0.78rem;
                color: var(--text-muted);
            }
        </style>
    </head>
    <body>

        {{-- Navbar --}}
        <nav class="nav">
            <div class="nav-brand">
                <span class="nav-brand-dot"></span>
                SIPdPGK
            </div>
            @if (Route::has('login'))
                <div class="nav-actions">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="btn-primary">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="btn-ghost">Masuk</a>
                    @endauth
                </div>
            @endif
        </nav>

        {{-- Hero --}}
        <section class="hero">
            <div class="hero-badge">
                <svg width="10" height="10" viewBox="0 0 10 10" fill="currentColor"><circle cx="5" cy="5" r="5"/></svg>
                Sistem Penggajian
            </div>
            <h1 class="hero-title">
                Kelola <span>Penggajian</span> Karyawan<br>dengan Mudah & Tepat
            </h1>
            <p class="hero-sub">
                Platform terpusat untuk mencatat, mengelola, dan mencetak slip gaji karyawan secara efisien.
            </p>
            <div class="hero-cta">
                @auth
                    <a href="{{ url('/dashboard') }}" class="btn-cta">
                        Buka Dashboard
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/></svg>
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn-cta">
                        Mulai Sekarang
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/></svg>
                    </a>
                @endauth
            </div>
        </section>

        <footer class="footer">
            &copy; {{ date('Y') }} SIPdPGK — Sistem Informasi Pengelolaan dan Pencatatan Gaji Karyawan
        </footer>

    </body>
</html>