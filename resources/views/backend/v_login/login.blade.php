<!DOCTYPE html>
<html dir="ltr" lang="id">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Sistem Manajemen Inventaris Apotek & POS berbasis Role-Based Access Control">
    <title>Masuk — Sistem Manajemen Inventaris Apotek</title>
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('image/logo-icon.png') }}">
    <link href="{{ asset('backend/dist/css/style.min.css') }}" rel="stylesheet">
    <style>
        :root {
            --apotek-teal: #0d9488;
            --apotek-teal-dark: #0f766e;
            --apotek-blue: #0284c7;
            --apotek-navy: #0f172a;
            --apotek-slate: #475569;
            --apotek-muted: #64748b;
            --apotek-border: #e2e8f0;
            --apotek-surface: #f8fafc;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            color: var(--apotek-navy);
            background:
                radial-gradient(circle at 12% 18%, rgba(13, 148, 136, 0.14), transparent 36%),
                radial-gradient(circle at 88% 82%, rgba(2, 132, 199, 0.15), transparent 38%),
                linear-gradient(135deg, #f0fdfa 0%, #eff6ff 52%, #f8fafc 100%);
        }

        .login-shell {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px 16px;
        }

        .login-card {
            width: 100%;
            max-width: 980px;
            background: #ffffff;
            border-radius: 24px;
            overflow: hidden;
            box-shadow:
                0 24px 60px -15px rgba(15, 23, 42, 0.16),
                0 4px 16px -4px rgba(13, 148, 136, 0.08);
            border: 1px solid rgba(226, 232, 240, 0.9);
            display: grid;
            grid-template-columns: 1.02fr 1fr;
        }

        .brand-panel {
            position: relative;
            padding: 48px 42px;
            color: #ffffff;
            background: linear-gradient(145deg, #0f766e 0%, #0369a1 58%, #0f172a 100%);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            overflow: hidden;
        }

        .brand-panel::before,
        .brand-panel::after {
            content: "";
            position: absolute;
            border-radius: 999px;
            pointer-events: none;
        }

        .brand-panel::before {
            width: 300px;
            height: 300px;
            top: -110px;
            right: -90px;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.16) 0%, rgba(255, 255, 255, 0) 70%);
        }

        .brand-panel::after {
            width: 240px;
            height: 240px;
            bottom: -90px;
            left: -70px;
            background: radial-gradient(circle, rgba(45, 212, 191, 0.22) 0%, rgba(45, 212, 191, 0) 70%);
        }

        .brand-logo-wrap {
            position: relative;
            z-index: 1;
            display: inline-flex;
            align-items: center;
            gap: 14px;
        }

        .brand-logo-box {
            width: 66px;
            height: 66px;
            border-radius: 16px;
            background: #ffffff;
            padding: 2px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.2);
            flex-shrink: 0;
            overflow: hidden;
        }

        .brand-logo-box img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            transform: scale(1.22);
        }

        .brand-pill {
            display: inline-block;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #ccfbf1;
            background: rgba(255, 255, 255, 0.14);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 999px;
            padding: 5px 12px;
            margin-bottom: 6px;
        }

        .brand-title {
            position: relative;
            z-index: 1;
            margin-top: 32px;
        }

        .brand-title h1 {
            font-size: 27px;
            font-weight: 700;
            line-height: 1.28;
            color: #ffffff;
            margin: 0 0 12px;
        }

        .brand-title p {
            font-size: 14.5px;
            line-height: 1.6;
            color: rgba(241, 245, 249, 0.88);
            margin: 0;
        }

        .feature-list {
            position: relative;
            z-index: 1;
            margin-top: 36px;
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .feature-item {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 12px 14px;
            border-radius: 14px;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.14);
            backdrop-filter: blur(6px);
        }

        .feature-icon {
            width: 32px;
            height: 32px;
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.18);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            color: #ffffff;
        }

        .feature-item strong {
            display: block;
            font-size: 13.5px;
            font-weight: 600;
            color: #ffffff;
            margin-bottom: 2px;
        }

        .feature-item span {
            display: block;
            font-size: 12.5px;
            line-height: 1.45;
            color: rgba(226, 232, 240, 0.88);
        }

        .form-panel {
            padding: 46px 44px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background: #ffffff;
        }

        .mobile-brand {
            display: none;
            align-items: center;
            gap: 12px;
            margin-bottom: 24px;
        }

        .mobile-brand-logo {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            border: 1px solid var(--apotek-border);
            background: #ffffff;
            padding: 2px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            overflow: hidden;
        }

        .mobile-brand-logo img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            transform: scale(1.22);
        }

        .form-heading h2 {
            font-size: 24px;
            font-weight: 700;
            color: var(--apotek-navy);
            margin: 0 0 6px;
        }

        .form-heading p {
            font-size: 14px;
            color: var(--apotek-muted);
            margin: 0 0 24px;
            line-height: 1.5;
        }

        .demo-box {
            background: var(--apotek-surface);
            border: 1px solid var(--apotek-border);
            border-radius: 14px;
            padding: 14px 16px;
            margin-bottom: 20px;
        }

        .demo-box-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 8px;
        }

        .demo-box label {
            font-size: 12.5px;
            font-weight: 600;
            color: var(--apotek-slate);
            margin: 0;
        }

        .demo-badge {
            font-size: 11px;
            font-weight: 600;
            color: var(--apotek-teal-dark);
            background: #ccfbf1;
            padding: 2px 8px;
            border-radius: 999px;
        }

        .modern-field {
            margin-bottom: 18px;
        }

        .modern-label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #334155;
            margin-bottom: 7px;
        }

        .input-wrap {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-leading-icon {
            position: absolute;
            left: 14px;
            color: #94a3b8;
            display: inline-flex;
            pointer-events: none;
            transition: color 0.18s ease;
        }

        .modern-input,
        .modern-select {
            width: 100%;
            height: 46px;
            border-radius: 12px;
            border: 1.5px solid var(--apotek-border);
            background: #ffffff;
            color: var(--apotek-navy);
            font-size: 14px;
            transition: border-color 0.18s ease, box-shadow 0.18s ease, background-color 0.18s ease;
        }

        .modern-select {
            height: 42px;
            padding: 0 12px;
            font-size: 13.5px;
        }

        .modern-input {
            padding: 0 44px 0 42px;
        }

        .modern-input:focus,
        .modern-select:focus {
            outline: none;
            border-color: var(--apotek-teal);
            box-shadow: 0 0 0 4px rgba(13, 148, 136, 0.14);
        }

        .input-wrap:focus-within .input-leading-icon {
            color: var(--apotek-teal);
        }

        .modern-input.is-invalid {
            border-color: #dc2626;
        }

        .modern-input.is-invalid:focus {
            box-shadow: 0 0 0 4px rgba(220, 38, 38, 0.14);
        }

        .password-toggle {
            position: absolute;
            right: 10px;
            width: 32px;
            height: 32px;
            border: none;
            background: transparent;
            color: #64748b;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: background-color 0.15s ease, color 0.15s ease;
        }

        .password-toggle:hover {
            background: #f1f5f9;
            color: var(--apotek-navy);
        }

        .btn-login-submit {
            width: 100%;
            height: 48px;
            margin-top: 6px;
            border: none;
            border-radius: 12px;
            font-size: 15px;
            font-weight: 600;
            color: #ffffff;
            background: linear-gradient(135deg, var(--apotek-teal) 0%, var(--apotek-blue) 100%);
            box-shadow: 0 10px 22px -6px rgba(13, 148, 136, 0.48);
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: transform 0.15s ease, box-shadow 0.15s ease, filter 0.15s ease;
        }

        .btn-login-submit:hover {
            transform: translateY(-1px);
            filter: brightness(1.03);
            box-shadow: 0 14px 26px -6px rgba(2, 132, 199, 0.45);
        }

        .btn-login-submit:active {
            transform: translateY(0);
        }

        .login-alert {
            border-radius: 12px;
            padding: 12px 14px;
            margin-bottom: 18px;
            font-size: 13.5px;
            border: 1px solid #fecaca;
            background: #fef2f2;
            color: #991b1b;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }

        .login-alert .close {
            border: none;
            background: transparent;
            color: #991b1b;
            font-size: 18px;
            line-height: 1;
            padding: 0 4px;
            cursor: pointer;
        }

        .field-error {
            display: block;
            margin-top: 6px;
            font-size: 12.5px;
            color: #dc2626;
            font-weight: 500;
        }

        .login-footer {
            margin-top: 26px;
            padding-top: 18px;
            border-top: 1px solid #f1f5f9;
            font-size: 12px;
            color: #94a3b8;
            text-align: center;
        }

        @media (max-width: 991.98px) {
            .login-card {
                max-width: 480px;
                grid-template-columns: 1fr;
            }

            .brand-panel {
                display: none;
            }

            .mobile-brand {
                display: flex;
            }

            .form-panel {
                padding: 34px 26px;
            }
        }
    </style>
</head>

<body>
    <div class="preloader">
        <div class="lds-ripple">
            <div class="lds-pos"></div>
            <div class="lds-pos"></div>
        </div>
    </div>

    <main class="login-shell">
        <section class="login-card" aria-label="Halaman Login Apotek">
            <aside class="brand-panel">
                <div>
                    <div class="brand-logo-wrap">
                        <div class="brand-logo-box">
                            <img src="{{ asset('image/logo.png') }}" alt="Logo Sistem Manajemen Inventaris Apotek">
                        </div>
                        <div>
                            <span class="brand-pill">Pharmacy Inventory &amp; POS</span>
                            <div style="font-size: 14px; font-weight: 600; color: #f8fafc;">
                                Sistem Manajemen Inventaris Apotek
                            </div>
                        </div>
                    </div>

                    <div class="brand-title">
                        <h1>Kelola Stok Obat &amp; Kasir Apotek Secara Terpadu</h1>
                        <p>
                            Platform terpusat untuk pemantauan batch, pengendalian masa kedaluwarsa,
                            persetujuan koreksi stok, hingga pelayanan kasir apotek.
                        </p>
                    </div>
                </div>

                <div class="feature-list">
                    <div class="feature-item">
                        <div class="feature-icon" aria-hidden="true">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/>
                                <polyline points="3.27 6.96 12 12.01 20.73 6.96"/>
                                <line x1="12" y1="22.08" x2="12" y2="12"/>
                            </svg>
                        </div>
                        <div>
                            <strong>Pelacakan Batch &amp; Kedaluwarsa</strong>
                            <span>Pantau stok minimum dan peringatan kedaluwarsa tiap rak secara akurat.</span>
                        </div>
                    </div>

                    <div class="feature-item">
                        <div class="feature-icon" aria-hidden="true">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="2" y="4" width="20" height="16" rx="2"/>
                                <path d="M6 12h4"/>
                                <path d="M14 12h4"/>
                                <path d="M6 16h12"/>
                            </svg>
                        </div>
                        <div>
                            <strong>POS Kasir &amp; Cetak Struk</strong>
                            <span>Transaksi penjualan otomatis memotong stok batch dan menyimpan struk.</span>
                        </div>
                    </div>

                    <div class="feature-item">
                        <div class="feature-icon" aria-hidden="true">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                                <path d="m9 12 2 2 4-4"/>
                            </svg>
                        </div>
                        <div>
                            <strong>Kontrol Akses 6 Peran (RBAC)</strong>
                            <span>Pemisahan hak akses aman untuk Pemilik, Apoteker, Gudang, Pembelian, Kasir, dan Teknis.</span>
                        </div>
                    </div>
                </div>
            </aside>

            <div class="form-panel">
                <div class="mobile-brand">
                    <div class="mobile-brand-logo">
                        <img src="{{ asset('image/logo.png') }}" alt="Logo Apotek">
                    </div>
                    <div>
                        <div style="font-size: 14px; font-weight: 700; color: #0f172a; line-height: 1.25;">
                            Sistem Manajemen Inventaris Apotek
                        </div>
                        <div style="font-size: 12px; color: #64748b;">Pharmacy Inventory &amp; POS</div>
                    </div>
                </div>

                <div class="form-heading">
                    <h2>Selamat Datang Kembali</h2>
                    <p>Masuk menggunakan akun staf Anda untuk mengakses dashboard operasional apotek.</p>
                </div>

                @if (session()->has('error'))
                    <div class="alert login-alert" role="alert">
                        <span><strong>Login gagal:</strong> {{ session('error') }}</span>
                        <button type="button" class="close" data-dismiss="alert" aria-label="Tutup">&times;</button>
                    </div>
                @endif

                <form id="backend-login-form" action="{{ route('backend.login') }}" method="post">
                    @csrf

                    @if (app()->environment(['local', 'testing']))
                        @php
                            $demoAccounts = [
                                ['role' => 'Pemilik', 'username' => 'pemilik', 'password' => 'Pemilik@12345'],
                                ['role' => 'Apoteker', 'username' => 'apoteker', 'password' => 'Apoteker@1234'],
                                ['role' => 'Gudang', 'username' => 'gudang', 'password' => 'Gudang@12345'],
                                ['role' => 'Pembelian', 'username' => 'pembelian', 'password' => 'Pembelian@123'],
                                ['role' => 'Kasir', 'username' => 'kasir', 'password' => 'Kasir@123456'],
                                ['role' => 'Teknis', 'username' => 'teknis', 'password' => 'Teknis@12345'],
                            ];
                        @endphp
                        <div class="demo-box">
                            <div class="demo-box-header">
                                <label for="pilih-akun">Pilih Akun (Uji Coba)</label>
                                <span class="demo-badge">Mode Lokal</span>
                            </div>
                            <select id="pilih-akun" class="modern-select">
                                <option value="">-- Pilih peran untuk isi otomatis --</option>
                                @foreach ($demoAccounts as $account)
                                    <option value="{{ $account['username'] }}"
                                        data-username="{{ $account['username'] }}"
                                        data-password="{{ $account['password'] }}">
                                        {{ $account['role'] }} ({{ $account['username'] }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    @endif

                    <div class="modern-field">
                        <label for="username" class="modern-label">Username</label>
                        <div class="input-wrap">
                            <span class="input-leading-icon" aria-hidden="true">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                                    <circle cx="12" cy="7" r="4"/>
                                </svg>
                            </span>
                            <input type="text" id="username" name="username" value="{{ old('username') }}"
                                class="modern-input @error('username') is-invalid @enderror"
                                placeholder="Masukkan username" autocomplete="username" autofocus>
                        </div>
                        @error('username')
                            <span class="field-error" role="alert">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="modern-field">
                        <label for="password" class="modern-label">Password</label>
                        <div class="input-wrap">
                            <span class="input-leading-icon" aria-hidden="true">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                                    <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                                </svg>
                            </span>
                            <input type="password" id="password" name="password"
                                class="modern-input @error('password') is-invalid @enderror"
                                placeholder="Masukkan Password" autocomplete="current-password">
                            <button type="button" id="toggle-password" class="password-toggle"
                                aria-label="Tampilkan password" title="Tampilkan / Sembunyikan password">
                                <svg id="eye-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>
                            </button>
                        </div>
                        @error('password')
                            <span class="field-error" role="alert">{{ $message }}</span>
                        @enderror
                    </div>

                    <button class="btn-login-submit" type="submit">
                        <span>Masuk ke Sistem</span>
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M5 12h14"/>
                            <path d="m12 5 7 7-7 7"/>
                        </svg>
                    </button>
                </form>

                <div class="login-footer">
                    &copy; {{ date('Y') }} Sistem Manajemen Inventaris Apotek &bull; Akses Terbatas Staf
                </div>
            </div>
        </section>
    </main>

    <script src="{{ asset('backend/libs/jquery/dist/jquery.min.js') }}"></script>
    <script src="{{ asset('backend/libs/popper.js/dist/umd/popper.min.js') }}"></script>
    <script src="{{ asset('backend/libs/bootstrap/dist/js/bootstrap.min.js') }}"></script>
    <script>
        $(".preloader").fadeOut();

        (function () {
            var accountSelect = document.getElementById('pilih-akun');
            var usernameInput = document.getElementById('username');
            var passwordInput = document.getElementById('password');
            var toggleButton = document.getElementById('toggle-password');
            var eyeIcon = document.getElementById('eye-icon');

            if (accountSelect && usernameInput && passwordInput) {
                accountSelect.addEventListener('change', function () {
                    var selected = accountSelect.options[accountSelect.selectedIndex];
                    usernameInput.value = selected ? (selected.getAttribute('data-username') || '') : '';
                    passwordInput.value = selected ? (selected.getAttribute('data-password') || '') : '';
                });
            }

            if (toggleButton && passwordInput && eyeIcon) {
                toggleButton.addEventListener('click', function () {
                    var isHidden = passwordInput.type === 'password';
                    passwordInput.type = isHidden ? 'text' : 'password';
                    toggleButton.setAttribute('aria-label', isHidden ? 'Sembunyikan password' : 'Tampilkan password');
                    eyeIcon.innerHTML = isHidden
                        ? '<path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/>'
                        : '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>';
                });
            }
        })();
    </script>
</body>

</html>
