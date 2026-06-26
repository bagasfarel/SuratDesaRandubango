<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>SIPADES | Login</title>

    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}" />

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">

    {{-- Vuexy CSS --}}
    <link rel="stylesheet" href="{{ asset('vuexy/assets/vendor/fonts/iconify-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('vuexy/assets/vendor/libs/node-waves/node-waves.css') }}">
    <link rel="stylesheet" href="{{ asset('vuexy/assets/vendor/css/core.css') }}">
    <link rel="stylesheet" href="{{ asset('vuexy/assets/css/demo.css') }}">
    <link rel="stylesheet" href="{{ asset('vuexy/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css') }}">
    <link rel="stylesheet" href="{{ asset('vuexy/assets/vendor/css/pages/page-auth.css') }}">

    <script src="{{ asset('vuexy/assets/vendor/js/helpers.js') }}"></script>
    <script src="{{ asset('vuexy/assets/js/config.js') }}"></script>
</head>

<body>

    <div class="container-xxl">

        <div class="authentication-wrapper authentication-basic container-p-y">

            <div class="authentication-inner">

                <div class="card">

                    <div class="card-body">

                        {{-- Logo --}}
                        <div class="app-brand justify-content-center mb-4">
                            <a href="{{ url('/') }}" class="app-brand-link">
                                <img src="{{ asset('vuexy/assets/img/favicon/icon-banner.png') }}"
                                    alt="SIPADES" height="60">
                            </a>
                        </div>

                        <h4 class="mb-1">
                            Selamat Datang 👋
                        </h4>

                        <p class="mb-4 text-muted">
                            Silakan login menggunakan NIK dan password Anda.
                        </p>

                        {{-- Validation Errors --}}
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <strong>Login Gagal</strong>
                                <ul class="mb-0 mt-2">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('login.submit') }}">
                            @csrf

                            {{-- NIK --}}
                            <div class="mb-3">

                                <label for="nik" class="form-label fw-semibold">
                                    <i class="ti tabler-id me-1"></i>
                                    NIK
                                </label>

                                <input type="text"
                                    id="nik"
                                    name="nik"
                                    value="{{ old('nik') }}"
                                    class="form-control @error('nik') is-invalid @enderror"
                                    placeholder="Masukkan NIK"
                                    autocomplete="off"
                                    autofocus
                                    required>

                                @error('nik')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>

                            {{-- Password --}}
                            <div class="mb-3">

                                <label for="password" class="form-label fw-semibold">
                                    <i class="ti tabler-lock me-1"></i>
                                    Password
                                </label>

                                <div class="input-group input-group-merge">

                                    <input type="password"
                                        id="password"
                                        name="password"
                                        class="form-control @error('password') is-invalid @enderror"
                                        placeholder="••••••••"
                                        required>

                                    <span class="input-group-text cursor-pointer"
                                        onclick="togglePassword()">

                                        <i id="passwordIcon"
                                            class="ti tabler-eye-off"></i>

                                    </span>

                                </div>

                                @error('password')
                                    <div class="invalid-feedback d-block">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>

                            <div class="mb-4">
                                <p class="mb-0 text-center">
                                    Belum memiliki akun?
                                    <a href="{{ route('register') }}">
                                        Daftar di sini
                                    </a>
                                </p>
                            </div>

                            <button type="submit" class="btn btn-primary d-grid w-100">
                                Login
                            </button>

                        </form>

                    </div>

                </div>

            </div>

        </div>

    </div>

    {{-- Verification Modal --}}
    @if (session('warning'))
        <div class="modal fade" id="verificationModal" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">

                    <div class="modal-header bg-warning">
                        <h5 class="modal-title">
                            Verifikasi Akun
                        </h5>

                        <button type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">
                        {{ session('warning') }}
                    </div>

                    <div class="modal-footer">
                        <button type="button"
                            class="btn btn-label-secondary"
                            data-bs-dismiss="modal">
                            Tutup
                        </button>
                    </div>

                </div>
            </div>
        </div>
    @endif

    {{-- JS --}}
    <script src="{{ asset('vuexy/assets/vendor/libs/jquery/jquery.js') }}"></script>
    <script src="{{ asset('vuexy/assets/vendor/libs/popper/popper.js') }}"></script>
    <script src="{{ asset('vuexy/assets/vendor/js/bootstrap.js') }}"></script>
    <script src="{{ asset('vuexy/assets/vendor/libs/node-waves/node-waves.js') }}"></script>
    <script src="{{ asset('vuexy/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js') }}"></script>
    <script src="{{ asset('vuexy/assets/vendor/js/menu.js') }}"></script>
    <script src="{{ asset('vuexy/assets/js/main.js') }}"></script>

    <script>
        function togglePassword() {
            const password = document.getElementById('password');
            const icon = document.getElementById('passwordIcon');

            if (password.type === 'password') {
                password.type = 'text';
                icon.classList.replace('tabler-eye-off', 'tabler-eye');
            } else {
                password.type = 'password';
                icon.classList.replace('tabler-eye', 'tabler-eye-off');
            }
        }

        @if (session('warning'))
            document.addEventListener('DOMContentLoaded', function() {
                new bootstrap.Modal(
                    document.getElementById('verificationModal')
                ).show();
            });
        @endif
    </script>

</body>

</html>