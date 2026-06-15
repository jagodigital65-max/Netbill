<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <!-- SEO Title -->
    <title>NETBILL - Aplikasi Billing Hotspot & Manajemen ISP RT/RW Net</title>

    <!-- SEO Meta -->
    <meta name="description"
        content="NETBILL adalah aplikasi billing hotspot dan manajemen pelanggan internet untuk RT/RW Net, ISP, voucher wifi, pembayaran tagihan, monitoring pelanggan, dan laporan keuangan.">

    <meta name="keywords"
        content="netbill, aplikasi billing hotspot, aplikasi isp, billing wifi, rt rw net, manajemen pelanggan internet, voucher wifi, mikrotik billing">

    <meta name="author" content="NETBILL">

    <!-- Open Graph Facebook -->
    <meta property="og:title" content="NETBILL - Aplikasi Billing Hotspot & ISP">
    <meta property="og:description"
        content="Aplikasi billing hotspot dan manajemen pelanggan internet RT/RW Net modern dan mudah digunakan.">
    <meta property="og:type" content="website">
    <meta property="og:image" content="<?= base_url(); ?>/public/logo.png">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="NETBILL - Aplikasi Billing Hotspot & ISP">
    <meta name="twitter:description"
        content="Aplikasi billing hotspot, voucher wifi, dan manajemen pelanggan internet RT/RW Net.">


    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com/">
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- core:css -->
    <link rel="stylesheet" href="<?= base_url(); ?>/public/assets/vendors/core/core.css">

    <!-- inject:css -->
    <link rel="stylesheet" href="<?= base_url(); ?>/public/assets/fonts/feather-font/css/iconfont.css">
    <link rel="stylesheet" href="<?= base_url(); ?>/public/assets/vendors/flag-icon-css/css/flag-icon.min.css">

    <!-- Layout styles -->
    <link rel="stylesheet" href="<?= base_url(); ?>/public/assets/css/demo1/style.min.css">

    <style>
        :root {
            --primary: #2563eb;
            --primary2: #06b6d4;
            --dark: #0f172a;
            --dark2: #111827;
            --gray: #64748b;
            --border: #e2e8f0;
            --light: #f8fafc;
        }

        * {
            font-family: 'Inter', sans-serif;
        }

        body {
            background:
                radial-gradient(circle at top left,
                    rgba(37, 99, 235, 0.08),
                    transparent 30%),
                radial-gradient(circle at bottom right,
                    rgba(6, 182, 212, 0.08),
                    transparent 30%),
                #f1f5f9;
            overflow-x: hidden;
        }

        .main-wrapper {
            width: 100%;
            min-height: 100vh;
        }

        .auth-page {
            min-height: 100vh;
            align-items: center;
        }

        .auth-card {
            background: #fff;
            border-radius: 30px;
            overflow: hidden;
            border: none;
            box-shadow:
                0 20px 60px rgba(15, 23, 42, 0.10),
                0 5px 20px rgba(15, 23, 42, 0.05);
        }

        /* LEFT SIDE */

        .auth-left {
            position: relative;
            background:
                linear-gradient(145deg,
                    #0f172a 0%,
                    #111827 40%,
                    #1e293b 100%);
            padding: 60px;
            color: white;
            min-height: 720px;
            overflow: hidden;
        }

        .auth-left::before {
            content: "";
            position: absolute;
            width: 450px;
            height: 450px;
            background: rgba(255, 255, 255, 0.04);
            border-radius: 50%;
            top: -150px;
            right: -120px;
        }

        .auth-left::after {
            content: "";
            position: absolute;
            width: 320px;
            height: 320px;
            background: rgba(37, 99, 235, 0.12);
            border-radius: 50%;
            bottom: -120px;
            left: -100px;
        }

        .brand-area {
            position: relative;
            z-index: 2;
        }

        .brand-logo {
            font-size: 44px;
            font-weight: 900;
            letter-spacing: 3px;
            margin-bottom: 15px;
        }

        .brand-logo span:first-child {
            color: white;
        }

        .brand-logo span:last-child {
            background: linear-gradient(135deg, #60a5fa, #22d3ee);

            /* Standard */
            background-clip: text;

            /* Webkit Support */
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;

            color: transparent;
        }

        .brand-desc {
            font-size: 16px;
            line-height: 30px;
            color: rgba(255, 255, 255, 0.75);
            max-width: 450px;
        }

        .feature-box {
            position: relative;
            z-index: 2;
            margin-top: 60px;
        }

        .feature-item {
            display: flex;
            align-items: center;
            gap: 18px;
            margin-bottom: 25px;
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(255, 255, 255, 0.05);
            padding: 18px 20px;
            border-radius: 18px;
            backdrop-filter: blur(10px);
        }

        .feature-icon {
            width: 52px;
            height: 52px;
            border-radius: 14px;
            background: linear-gradient(135deg,
                    rgba(37, 99, 235, 0.3),
                    rgba(6, 182, 212, 0.3));
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
        }

        .feature-text h5 {
            margin: 0;
            font-size: 15px;
            font-weight: 700;
        }

        .feature-text p {
            margin: 4px 0 0;
            font-size: 13px;
            color: rgba(255, 255, 255, 0.65);
        }

        /* RIGHT SIDE */

        .auth-right {
            padding: 70px 55px;
            background: #ffffff;
        }

        .welcome-text {
            margin-bottom: 35px;
        }

        .welcome-text h2 {
            font-size: 34px;
            font-weight: 800;
            color: var(--dark);
            margin-bottom: 10px;
        }

        .welcome-text p {
            color: var(--gray);
            font-size: 15px;
            margin: 0;
        }

        .form-label {
            font-size: 14px;
            font-weight: 700;
            color: #334155;
            margin-bottom: 10px;
        }

        .form-control {
            height: 56px;
            border-radius: 16px;
            border: 1px solid var(--border);
            background: #fff;
            padding: 0 18px;
            font-size: 14px;
            transition: all .3s ease;
        }

        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.10);
        }

        .input-group-custom {
            position: relative;
            margin-bottom: 22px;
        }

        .input-icon {
            position: absolute;
            right: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 18px;
        }

        .remember-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 28px;
        }

        .remember-section label {
            font-size: 14px;
            color: var(--gray);
        }

        .forgot-link {
            color: var(--primary);
            font-size: 14px;
            text-decoration: none;
            font-weight: 600;
        }

        .forgot-link:hover {
            color: var(--primary2);
        }

        .btn-login {
            height: 58px;
            border: none;
            border-radius: 16px;
            width: 100%;
            font-size: 15px;
            font-weight: 700;
            color: white;
            background: linear-gradient(135deg,
                    var(--primary),
                    var(--primary2));
            transition: all .3s ease;
            box-shadow: 0 10px 25px rgba(37, 99, 235, 0.18);
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 18px 35px rgba(37, 99, 235, 0.25);
        }

        .alert {
            border: none;
            border-radius: 16px;
            padding: 16px 18px;
            font-size: 14px;
        }

        .footer-auth {
            margin-top: 35px;
            text-align: center;
            color: #94a3b8;
            font-size: 13px;
        }

        @media(max-width: 991px) {

            .auth-left {
                display: none;
            }

            .auth-right {
                padding: 45px 30px;
            }

            .welcome-text h2 {
                font-size: 28px;
            }
        }
    </style>
</head>

<body>

    <div class="main-wrapper">
        <div class="page-wrapper full-page">
            <div class="page-content d-flex align-items-center justify-content-center">

                <div class="row w-100 mx-0 auth-page">
                    <div class="col-xl-10 col-12 mx-auto">

                        <div class="card auth-card">

                            <div class="row g-0">

                                <!-- LEFT -->
                                <div class="col-lg-6">

                                    <div class="auth-left">

                                        <div class="brand-area">

                                            <div class="brand-logo">
                                                <span>NET</span><span>BILL</span>
                                            </div>

                                            <p class="brand-desc">
                                                Modern SaaS billing platform designed for digital businesses,
                                                subscription management, customer automation, and smart financial operations.
                                            </p>

                                        </div>

                                        <div class="feature-box">

                                            <div class="feature-item">
                                                <div class="feature-icon">
                                                    <i data-feather="credit-card"></i>
                                                </div>

                                                <div class="feature-text">
                                                    <h5>Smart Billing Automation</h5>
                                                    <p>Automate invoices, payments, and recurring subscriptions.</p>
                                                </div>
                                            </div>

                                            <div class="feature-item">
                                                <div class="feature-icon">
                                                    <i data-feather="shield"></i>
                                                </div>

                                                <div class="feature-text">
                                                    <h5>Enterprise Security</h5>
                                                    <p>Protected authentication system with secure infrastructure.</p>
                                                </div>
                                            </div>

                                            <div class="feature-item">
                                                <div class="feature-icon">
                                                    <i data-feather="bar-chart-2"></i>
                                                </div>

                                                <div class="feature-text">
                                                    <h5>Realtime Analytics</h5>
                                                    <p>Monitor transactions, revenue, and customer insights instantly.</p>
                                                </div>
                                            </div>

                                        </div>

                                    </div>

                                </div>

                                <!-- RIGHT -->
                                <div class="col-lg-6">

                                    <div class="auth-right">

                                        <div class="welcome-text">
                                            <h2>Welcome Back</h2>
                                            <p>
                                                Sign in to continue accessing your dashboard.
                                            </p>
                                        </div>

                                        <form method="post" action="<?= base_url(); ?>/Auth/processLogin">

                                            <div class="input-group-custom">

                                                <label class="form-label">
                                                    Email Address
                                                </label>

                                                <input type="email"
                                                    class="form-control"
                                                    name="email"
                                                    placeholder="Enter your email"
                                                    required>

                                                <div class="input-icon">
                                                    <i data-feather="mail"></i>
                                                </div>

                                            </div>

                                            <div class="input-group-custom">

                                                <label class="form-label">
                                                    Password
                                                </label>

                                                <input type="password"
                                                    class="form-control password"
                                                    name="password"
                                                    placeholder="Enter your password"
                                                    required>

                                                <div class="input-icon">
                                                    <i data-feather="lock"></i>
                                                </div>

                                            </div>

                                            <div class="remember-section">

                                                <div>
                                                    <input type="checkbox"
                                                        id="showPassword"
                                                        class="lihat">

                                                    <label for="showPassword">
                                                        Show Password
                                                    </label>
                                                </div>

                                                <a href="#"
                                                    class="forgot-link">
                                                    Forgot Password?
                                                </a>

                                            </div>

                                            <?php if (session()->getFlashdata('error')) : ?>
                                                <div class="alert alert-danger">
                                                    <?= session()->getFlashdata('error') ?>
                                                </div>
                                            <?php endif; ?>

                                            <?php if (isset($validation)) : ?>
                                                <div class="alert alert-danger">
                                                    <?= $validation->listErrors() ?>
                                                </div>
                                            <?php endif; ?>

                                            <button type="submit"
                                                class="btn btn-login">
                                                Sign In to Dashboard
                                            </button>

                                        </form>

                                        <div class="footer-auth">
                                            © <?= date('Y'); ?> NETBILL SaaS Platform.
                                            All rights reserved.
                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- core:js -->
    <script src="<?= base_url(); ?>/public/assets/vendors/core/core.js"></script>

    <!-- inject:js -->
    <script src="<?= base_url(); ?>/public/assets/vendors/feather-icons/feather.min.js"></script>
    <script src="<?= base_url(); ?>/public/assets/js/template.js"></script>

    <script>
        feather.replace();

        $(document).ready(function() {

            $('.lihat').click(function() {

                if ($(this).is(':checked')) {
                    $('.password').attr('type', 'text');
                } else {
                    $('.password').attr('type', 'password');
                }

            });

        });
    </script>

</body>

</html>