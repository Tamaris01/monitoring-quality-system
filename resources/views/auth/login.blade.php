<!DOCTYPE html>
<html lang="{{ app()->getLocale() == 'zh_CN' ? 'zh-CN' : app()->getLocale() }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('messages.login') }} - Production & Quality Monitoring</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
        rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <style>
        * {
            font-family: 'Inter', sans-serif;
        }

        body {
            min-height: 100vh;
            background: #f5f6f8;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        /* Language Selector */
        .language-selector {
            position: absolute;
            top: 25px;
            right: 30px;
            z-index: 10;
            width: 155px;
        }

        .language-selector select {
            height: 40px;
            border-radius: 9px;
            border: 1px solid #e2e5e9;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            background-color: white;
        }

        .login-container {
            width: 100%;
            max-width: 1000px;
            min-height: 580px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 15px 50px rgba(0, 0, 0, .08);
        }

        .login-banner {
            background: linear-gradient(145deg, #f97316, #ea580c);
            color: white;
            padding: 55px 45px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .brand {
            font-size: 17px;
            font-weight: 800;
            letter-spacing: .5px;
        }

        .banner-content h1 {
            font-size: 34px;
            font-weight: 800;
            line-height: 1.3;
            margin-bottom: 18px;
        }

        .banner-content p {
            color: rgba(255, 255, 255, .85);
            font-size: 14px;
            line-height: 1.8;
        }

        .banner-icon {
            font-size: 100px;
            opacity: .9;
            text-align: center;
            margin-top: 25px;
        }

        .banner-footer {
            font-size: 12px;
            color: rgba(255, 255, 255, .8);
        }

        .login-form {
            padding: 80px 55px 65px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .login-form h2 {
            font-size: 27px;
            font-weight: 800;
            color: #222;
            margin-bottom: 8px;
        }

        .login-description {
            color: #888;
            font-size: 13px;
            margin-bottom: 35px;
        }

        .form-label {
            font-size: 13px;
            font-weight: 600;
            color: #444;
            margin-bottom: 9px;
        }

        .form-control {
            height: 48px;
            border-radius: 9px;
            border: 1px solid #e2e5e9;
            font-size: 13px;
            padding: 12px 15px;
        }

        .form-control:focus {
            border-color: #f97316;
            box-shadow: 0 0 0 3px rgba(249, 115, 22, .1);
        }

        .input-group-text {
            background: white;
            border: 1px solid #e2e5e9;
            border-radius: 9px;
            color: #888;
        }

        .input-group .form-control {
            border-left: 0;
        }

        .input-group:focus-within .input-group-text {
            border-color: #f97316;
        }

        .password-toggle {
            cursor: pointer;
        }

        .btn-login {
            height: 48px;
            background: #f97316;
            border: none;
            border-radius: 9px;
            color: white;
            font-size: 14px;
            font-weight: 700;
            margin-top: 12px;
            transition: .2s;
        }

        .btn-login:hover {
            background: #ea580c;
            color: white;
            transform: translateY(-1px);
        }

        .login-note {
            font-size: 12px;
            color: #999;
            text-align: center;
            margin-top: 30px;
        }

        @media (max-width: 768px) {
            .language-selector {
                top: 12px;
                right: 12px;
                width: 135px;
            }

            .login-container {
                grid-template-columns: 1fr;
                max-width: 450px;
            }

            .login-banner {
                padding: 30px;
                min-height: 210px;
            }

            .banner-content h1 {
                font-size: 24px;
            }

            .banner-icon {
                display: none;
            }

            .banner-footer {
                margin-top: 25px;
            }

            .login-form {
                padding: 45px 30px 40px;
            }
        }
    </style>
</head>

<body>

    <!-- Pilihan Bahasa -->
    <div class="language-selector">
        <form action="{{ route('language.switch') }}" method="POST">
            @csrf

            <select name="locale"
                class="form-select"
                onchange="this.form.submit()">

                <option value="id" {{ app()->getLocale() == 'id' ? 'selected' : '' }}>
                    🇮🇩 Indonesia
                </option>

                <option value="en" {{ app()->getLocale() == 'en' ? 'selected' : '' }}>
                    🇬🇧 English
                </option>

                <option value="zh_CN" {{ app()->getLocale() == 'zh_CN' ? 'selected' : '' }}>
                    🇨🇳 中文
                </option>

            </select>
        </form>
    </div>

    <div class="login-container">

        <!-- Bagian Banner -->
        <div class="login-banner">

            <div class="brand">
                <i class="bi bi-bar-chart-fill me-2"></i>
                PQ MONITORING
            </div>

            <div class="banner-content">
                <h1>{{ __('messages.app_name') }} System</h1>

                <p>
                    {{ app()->getLocale() == 'id'
                        ? 'Sistem terintegrasi untuk memantau aktivitas produksi, inspeksi kualitas, serta pengelolaan data secara efektif dan terstruktur.'
                        : (app()->getLocale() == 'en'
                            ? 'An integrated system for monitoring production activities, quality inspections, and data management efficiently.'
                            : '用于监控生产活动、质量检验及高效数据管理的一体化系统。') }}
                </p>

                <div class="banner-icon">
                    <i class="bi bi-clipboard2-data"></i>
                </div>
            </div>

            <div class="banner-footer">
                © {{ date('Y') }} Production & Quality Monitoring System
            </div>

        </div>

        <!-- Bagian Form Login -->
        <div class="login-form">

            <div class="mb-4">
                <h2>
                    {{ app()->getLocale() == 'id'
                        ? 'Selamat Datang!'
                        : (app()->getLocale() == 'en' ? 'Welcome!' : '欢迎！') }}
                </h2>

                <p class="login-description">
                    {{ app()->getLocale() == 'id'
                        ? 'Silakan masuk untuk mengakses sistem.'
                        : (app()->getLocale() == 'en'
                            ? 'Please sign in to access the system.'
                            : '请登录以访问系统。') }}
                </p>
            </div>

            @if ($errors->any())
            <div class="alert alert-danger py-2 small">
                <i class="bi bi-exclamation-circle me-1"></i>
                {{ $errors->first() }}
            </div>
            @endif

            <form action="{{ route('login.process') }}" method="POST">
                @csrf

                <!-- Username / Email -->
                <div class="mb-4">
                    <label class="form-label">
                        {{ app()->getLocale() == 'id'
                            ? 'Username atau Email'
                            : (app()->getLocale() == 'en' ? 'Username or Email' : '用户名或电子邮件') }}
                    </label>

                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="bi bi-person"></i>
                        </span>

                        <input
                            type="text"
                            name="login"
                            class="form-control"
                            placeholder="{{ app()->getLocale() == 'id'
                                ? 'Masukkan username atau email'
                                : (app()->getLocale() == 'en'
                                    ? 'Enter username or email'
                                    : '请输入用户名或电子邮件') }}"
                            value="{{ old('login') }}"
                            required
                            autofocus>
                    </div>
                </div>

                <!-- Password -->
                <div class="mb-3">
                    <label class="form-label">
                        {{ app()->getLocale() == 'id'
                            ? 'Password'
                            : (app()->getLocale() == 'en' ? 'Password' : '密码') }}
                    </label>

                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="bi bi-lock"></i>
                        </span>

                        <input
                            type="password"
                            name="password"
                            id="password"
                            class="form-control"
                            placeholder="{{ app()->getLocale() == 'id'
                                ? 'Masukkan password'
                                : (app()->getLocale() == 'en'
                                    ? 'Enter password'
                                    : '请输入密码') }}"
                            required>

                        <span class="input-group-text password-toggle"
                            onclick="togglePassword()">
                            <i class="bi bi-eye" id="eyeIcon"></i>
                        </span>
                    </div>
                </div>

                <!-- Tombol Login -->
                <button type="submit" class="btn btn-login w-100">
                    {{ app()->getLocale() == 'id'
                        ? 'Masuk ke Sistem'
                        : (app()->getLocale() == 'en'
                            ? 'Sign In'
                            : '登录系统') }}

                    <i class="bi bi-arrow-right ms-2"></i>
                </button>

            </form>

            <div class="login-note">
                {{ app()->getLocale() == 'id'
                    ? 'Pastikan username dan password Anda benar.'
                    : (app()->getLocale() == 'en'
                        ? 'Please make sure your username and password are correct.'
                        : '请确认您的用户名和密码正确。') }}
            </div>

        </div>

    </div>

    <script>
        function togglePassword() {
            const password = document.getElementById('password');
            const eyeIcon = document.getElementById('eyeIcon');

            if (password.type === 'password') {
                password.type = 'text';
                eyeIcon.classList.replace('bi-eye', 'bi-eye-slash');
            } else {
                password.type = 'password';
                eyeIcon.classList.replace('bi-eye-slash', 'bi-eye');
            }
        }
    </script>

</body>

</html>