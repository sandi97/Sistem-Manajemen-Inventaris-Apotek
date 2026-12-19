<!DOCTYPE html>
<html dir="ltr" lang="id">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Sistem Manajemen Inventaris Apotek">
    <title>Masuk — Sistem Manajemen Inventaris Apotek</title>
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('image/logo-icon.png') }}">
    <link href="{{ asset('backend/dist/css/style.min.css') }}" rel="stylesheet">
    <style>
        body {
            background-color: #eeeeee;
            min-height: 100vh;
            margin: 0;
            color: #3e5569;
        }

        .login-wrapper {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 24px 16px;
        }

        .login-card {
            width: 100%;
            max-width: 420px;
            background: #ffffff;
            border: 1px solid #dee2e6;
            border-radius: 4px;
            overflow: hidden;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.04);
        }

        .login-card-header {
            background-color: #1f262d;
            border-bottom: 3px solid #27a9e3;
            padding: 20px 24px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .login-logo-box {
            width: 44px;
            height: 44px;
            border-radius: 6px;
            background: #ffffff;
            padding: 3px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            overflow: hidden;
        }

        .login-logo-box img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            transform: scale(1.18);
        }

        .login-brand-title {
            margin: 0;
            font-size: 15px;
            font-weight: 600;
            line-height: 1.3;
            color: #ffffff;
        }

        .login-brand-subtitle {
            margin: 2px 0 0;
            font-size: 12px;
            color: #adb5bd;
        }

        .login-card-body {
            padding: 24px;
        }

        .login-heading {
            font-size: 18px;
            font-weight: 600;
            color: #3e5569;
            margin: 0 0 4px;
        }

        .login-subheading {
            font-size: 13px;
            color: #6c757d;
            margin: 0 0 20px;
        }

        .demo-account-box {
            background-color: #f8f9fa;
            border: 1px solid #e9ecef;
            border-radius: 4px;
            padding: 12px;
            margin-bottom: 18px;
        }

        .demo-account-box label {
            font-size: 12px;
            font-weight: 600;
            color: #4f5467;
            margin-bottom: 6px;
        }

        .form-group label {
            font-size: 13px;
            font-weight: 600;
            color: #3e5569;
            margin-bottom: 6px;
        }

        .form-control {
            border-color: #e9ecef;
            border-radius: 2px;
            height: 38px;
            font-size: 13.5px;
        }

        .form-control:focus {
            border-color: #27a9e3;
            box-shadow: none;
        }

        .btn-toggle-password {
            border-color: #e9ecef;
            background: #f8f9fa;
            color: #6c757d;
            border-radius: 0 2px 2px 0;
            font-size: 12.5px;
            padding: 0 12px;
        }

        .btn-toggle-password:hover {
            background: #e9ecef;
            color: #3e5569;
        }

        .btn-login {
            height: 40px;
            font-size: 14px;
            font-weight: 600;
            border-radius: 2px;
        }

        .login-footer {
            margin-top: 16px;
            font-size: 12px;
            color: #6c757d;
            text-align: center;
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

    <div class="login-wrapper">
        <div class="login-card">
            <div class="login-card-header">
                <div class="login-logo-box">
                    <img src="{{ asset('image/logo.png') }}" alt="Logo Sistem Manajemen Inventaris Apotek">
                </div>
                <div>
                    <h1 class="login-brand-title">Sistem Manajemen Inventaris Apotek</h1>
                    <p class="login-brand-subtitle">Masuk ke panel operasional</p>
                </div>
            </div>

            <div class="login-card-body">
                <h2 class="login-heading">Login</h2>
                <p class="login-subheading">Masukkan username dan password akun Anda.</p>

                @if (session()->has('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <strong>Login gagal:</strong> {{ session('error') }}
                        <button type="button" class="close" data-dismiss="alert" aria-label="Tutup">
                            <span aria-hidden="true">&times;</span>
                        </button>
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
                        <div class="demo-account-box">
                            <label for="pilih-akun" class="d-block">Pilih Akun (Uji Coba)</label>
                            <select id="pilih-akun" class="form-control">
                                <option value="">-- Pilih Akun --</option>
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

                    <div class="form-group">
                        <label for="username">Username</label>
                        <input type="text" id="username" name="username" value="{{ old('username') }}"
                            class="form-control @error('username') is-invalid @enderror"
                            placeholder="Masukkan username" autocomplete="username" autofocus>
                        @error('username')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="password">Password</label>
                        <div class="input-group">
                            <input type="password" id="password" name="password"
                                class="form-control @error('password') is-invalid @enderror"
                                placeholder="Masukkan Password" autocomplete="current-password">
                            <div class="input-group-append">
                                <button type="button" id="toggle-password" class="btn btn-toggle-password"
                                    aria-label="Tampilkan password">
                                    Lihat
                                </button>
                            </div>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary btn-block btn-login mt-4">Masuk</button>
                </form>
            </div>
        </div>

        <div class="login-footer">
            Sistem Manajemen Inventaris Apotek
        </div>
    </div>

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

            if (accountSelect && usernameInput && passwordInput) {
                accountSelect.addEventListener('change', function () {
                    var selected = accountSelect.options[accountSelect.selectedIndex];
                    usernameInput.value = selected ? (selected.getAttribute('data-username') || '') : '';
                    passwordInput.value = selected ? (selected.getAttribute('data-password') || '') : '';
                });
            }

            if (toggleButton && passwordInput) {
                toggleButton.addEventListener('click', function () {
                    var isHidden = passwordInput.type === 'password';
                    passwordInput.type = isHidden ? 'text' : 'password';
                    toggleButton.textContent = isHidden ? 'Tutup' : 'Lihat';
                    toggleButton.setAttribute('aria-label', isHidden ? 'Sembunyikan password' : 'Tampilkan password');
                });
            }
        })();
    </script>
</body>

</html>
