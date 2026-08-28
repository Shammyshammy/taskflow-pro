<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $settings->site_name ?? 'TaskFlow Pro' }} - @yield('title', 'Login')</title>

    <!-- Favicon -->
    @if(!empty($settings->favicon))
    <link href="{{ asset('storage/app/public/'.$settings->favicon)}}" rel="icon" type="image/x-icon" />
    @endif

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --primary: #4f46e5;
            --primary-dark: #4338ca;
            --bg-dark: #0f0f1a;
            --card-bg: rgba(255,255,255,0.03);
        }

        * {
            font-family: 'Inter', sans-serif;
        }

        body {
            background: var(--bg-dark);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            padding: 20px;
        }

        .login-container {
            width: 100%;
            max-width: 440px;
        }

        .login-card {
            background: rgba(255,255,255,0.03);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255,255,255,0.06);
            border-radius: 24px;
            padding: 48px 40px;
            box-shadow: 0 25px 60px rgba(0,0,0,0.5);
        }

        .login-logo {
            text-align: center;
            margin-bottom: 32px;
        }

        .login-logo .logo-icon {
            width: 64px;
            height: 64px;
            background: var(--primary);
            border-radius: 16px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            font-weight: 800;
            color: white;
            margin-bottom: 16px;
        }

        .login-logo h1 {
            font-size: 24px;
            font-weight: 700;
            color: white;
            letter-spacing: -0.5px;
        }

        .login-logo h1 span {
            color: var(--primary);
        }

        .login-logo p {
            color: #8b8ba0;
            font-size: 14px;
            margin-top: 4px;
        }

        .form-control {
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 12px;
            padding: 14px 16px;
            color: white;
            font-size: 14px;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            background: rgba(255,255,255,0.08);
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(79,70,229,0.15);
            color: white;
        }

        .form-control::placeholder {
            color: #5a5a72;
        }

        .form-label {
            color: #c8c8dd;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 6px;
        }

        .btn-login {
            background: var(--primary);
            border: none;
            border-radius: 12px;
            padding: 14px;
            font-weight: 600;
            font-size: 15px;
            color: white;
            width: 100%;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .btn-login:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 8px 30px rgba(79,70,229,0.3);
        }

        .btn-login:active {
            transform: translateY(0);
        }

        .alert-custom {
            border-radius: 12px;
            padding: 12px 16px;
            font-size: 13px;
            border: none;
        }

        .alert-danger-custom {
            background: rgba(239,68,68,0.12);
            color: #f87171;
            border: 1px solid rgba(239,68,68,0.15);
        }

        .alert-success-custom {
            background: rgba(16,185,129,0.12);
            color: #34d399;
            border: 1px solid rgba(16,185,129,0.15);
        }

        .input-icon {
            position: relative;
        }

        .input-icon .icon {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #5a5a72;
            font-size: 16px;
        }

        .input-icon .form-control {
            padding-left: 46px;
        }

        .input-icon .toggle-password {
            position: absolute;
            right: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #5a5a72;
            background: none;
            border: none;
            cursor: pointer;
            padding: 0;
        }

        .input-icon .toggle-password:hover {
            color: #c8c8dd;
        }

        .security-badge {
            background: rgba(251,191,36,0.08);
            border: 1px solid rgba(251,191,36,0.12);
            border-radius: 12px;
            padding: 12px 16px;
            margin-top: 20px;
        }

        .security-badge .badge-icon {
            color: #fbbf24;
            font-size: 16px;
            margin-right: 10px;
        }

        .security-badge .badge-text {
            color: #fbbf24;
            font-size: 12px;
        }

        .security-badge .badge-text strong {
            display: block;
            font-size: 13px;
        }

        .footer-text {
            color: #5a5a72;
            font-size: 13px;
            text-align: center;
            margin-top: 20px;
        }

        .footer-text a {
            color: var(--primary);
            text-decoration: none;
        }

        .footer-text a:hover {
            text-decoration: underline;
        }

        @media (max-width: 480px) {
            .login-card {
                padding: 32px 20px;
            }
        }
    </style>
</head>
<body>

    <div class="login-container">
        <div class="login-card">

            <!-- Logo -->
            <div class="login-logo">
                <div class="logo-icon">
                    <i class="fas fa-tasks"></i>
                </div>
                <h1>Task<span>Flow</span></h1>
                <p>Project Management System</p>
            </div>

            <!-- Alerts -->
            @if(session('message'))
                <div class="alert alert-custom alert-danger-custom mb-4">
                    <i class="fas fa-exclamation-circle me-2"></i> {{ session('message') }}
                </div>
            @endif

            @if(session('success'))
                <div class="alert alert-custom alert-success-custom mb-4">
                    <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-custom alert-danger-custom mb-4">
                    <i class="fas fa-exclamation-circle me-2"></i> {{ $errors->first() }}
                </div>
            @endif

            <!-- Login Form -->
            <form method="POST" action="{{ route('adminlogin') }}">
                @csrf

                <!-- Email -->
                <div class="mb-4">
                    <label for="email" class="form-label">Email Address</label>
                    <div class="input-icon">
                        <span class="icon"><i class="fas fa-envelope"></i></span>
                        <input
                            id="email"
                            name="email"
                            type="email"
                            class="form-control"
                            placeholder="admin@example.com"
                            value="{{ old('email') }}"
                            required
                            autofocus>
                    </div>
                </div>

                <!-- Password -->
                <div class="mb-4">
                    <label for="password" class="form-label">Password</label>
                    <div class="input-icon" x-data="{ show: false }">
                        <span class="icon"><i class="fas fa-lock"></i></span>
                        <input
                            id="password"
                            name="password"
                            :type="show ? 'text' : 'password'"
                            class="form-control"
                            placeholder="Enter your password"
                            required>
                        <button type="button" class="toggle-password" @click="show = !show">
                            <i class="fas" :class="show ? 'fa-eye-slash' : 'fa-eye'"></i>
                        </button>
                    </div>
                </div>

                <!-- Submit -->
                <button type="submit" class="btn-login">
                    <i class="fas fa-sign-in-alt me-2"></i> Sign In
                </button>

                <!-- Security Notice -->
                <div class="security-badge">
                    <div class="d-flex align-items-start">
                        <span class="badge-icon"><i class="fas fa-shield-alt"></i></span>
                        <div class="badge-text">
                            <strong>Secure Access</strong>
                            All login attempts are logged and monitored.
                        </div>
                    </div>
                </div>

            </form>
        </div>

        <!-- Footer -->
        <div class="footer-text">
            Need help? Contact <a href="mailto:support@taskflow.com">support@taskflow.com</a>
        </div>
    </div>

    <!-- Alpine.js for password toggle -->
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

</body>
</html>