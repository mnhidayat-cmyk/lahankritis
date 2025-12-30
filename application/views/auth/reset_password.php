<?php
defined('BASEPATH') or exit('No direct script access allowed');
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <base href="../../../" />
    <title>Reset Kata Sandi - Lahan Kritis</title>
    <meta charset="utf-8" />
    <link rel="shortcut icon" href="<?= base_url('assets/favicon.ico') ?>" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700" />
    <link href="<?= base_url('assets/plugins/global/plugins.bundle.css') ?>" rel="stylesheet" type="text/css" />
    <link href="<?= base_url('assets/css/style.bundle.css') ?>" rel="stylesheet" type="text/css" />
    <script>
        var defaultThemeMode = "light";
        var themeMode;
        if (document.documentElement) {
            if (document.documentElement.hasAttribute("data-bs-theme-mode")) {
                themeMode = document.documentElement.getAttribute("data-bs-theme-mode");
            } else {
                if (localStorage.getItem("data-bs-theme") !== null) {
                    themeMode = localStorage.getItem("data-bs-theme");
                } else {
                    themeMode = defaultThemeMode;
                }
            }
            if (themeMode === "system") {
                themeMode = window.matchMedia("(prefers-color-scheme: dark)").matches ? "dark" : "light";
            }
            document.documentElement.setAttribute("data-bs-theme", themeMode);
        }
    </script>
    <style>
        #kt_logo {
            width: 500px;
        }

        @media (max-width: 768px) {
            #kt_logo {
                width: 300px;
            }
        }
    </style>
</head>

<body id="kt_body" class="app-blank bgi-size-cover bgi-attachment-fixed bgi-position-center bgi-no-repeat">
    <div class="d-flex flex-column flex-root" id="kt_app_root">
        <style>
            body {
                background-image: url('assets/media/auth/bg-esppd-auth.webp');
            }

            [data-bs-theme="dark"] body {
                background-image: url('assets/media/auth/bg-esppd-auth.webp');
            }
        </style>

        <div class="d-flex flex-column flex-column-fluid flex-lg-row">
            <!-- Aside -->
            <div class="d-flex flex-center w-lg-50 pt-15 pt-lg-0 px-10">
                <div class="d-flex flex-center flex-lg-start flex-column">
                    <div class="mb-7">
                        <img id="kt_logo" alt="Logo" src="assets/media/logos/esppd.webp" />
                    </div>
                </div>
            </div>

            <!-- Body -->
            <div class="d-flex flex-column-fluid flex-lg-row-auto justify-content-center justify-content-lg-end p-12 p-lg-20">
                <div class="bg-body d-flex flex-column align-items-stretch flex-center rounded-4 w-md-600px p-20">
                    <div class="d-flex flex-center flex-column flex-column-fluid px-lg-10 pb-15 pb-lg-20">
                        <!-- Form -->
                        <form class="form w-100" method="post" id="reset_password_form" action="<?= base_url('auth/reset_password') ?>">
                            <!-- Heading -->
                            <div class="text-center mb-11">
                                <h1 class="text-gray-900 fw-bolder mb-3">Reset Kata Sandi</h1>
                                <div class="text-gray-500 fw-semibold fs-6">
                                    Masukkan kata sandi baru Anda
                                </div>
                            </div>

                            <!-- Alerts -->
                            <?php if (validation_errors()): ?>
                                <div class="alert alert-danger mb-4" role="alert">
                                    <i class="ki-duotone ki-information fs-2"><span class="path1"></span><span class="path2"></span></i>
                                    <div class="d-flex flex-column">
                                        <h4 class="mb-1 text-danger">Kesalahan Validasi</h4>
                                        <?= validation_errors() ?>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <?php if ($this->session->flashdata('error')): ?>
                                <div class="alert alert-danger mb-4" role="alert">
                                    <i class="ki-duotone ki-information fs-2"><span class="path1"></span><span class="path2"></span></i>
                                    <div class="d-flex flex-column">
                                        <h4 class="mb-1 text-danger">Gagal</h4>
                                        <span><?= $this->session->flashdata('error') ?></span>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <!-- Token (Hidden) -->
                            <input type="hidden" name="token" value="<?= isset($token) ? $token : '' ?>" />

                            <!-- New Password -->
                            <div class="fv-row mb-4">
                                <label class="d-flex align-items-center fs-5 fw-semibold mb-2">Kata Sandi Baru <span class="ms-1 fs-8 fw-bold text-danger">*</span></label>
                                <div class="position-relative">
                                    <input type="password" name="password" class="form-control form-control-solid form-control-lg" required />
                                    <span class="btn btn-sm btn-icon position-absolute translate-middle top-50 end-0 me-n2" data-toggle-password>
                                        <i class="ki-duotone ki-eye-slash fs-1"><span class="path1"></span><span class="path2"></span></i>
                                        <i class="ki-duotone ki-eye d-none fs-1"><span class="path1"></span><span class="path2"></span></i>
                                    </span>
                                </div>
                                <small class="text-muted d-block mt-2">Minimal 8 karakter, kombinasi huruf, angka, dan simbol</small>
                            </div>

                            <!-- Password Strength Indicator -->
                            <div class="mb-4">
                                <div class="d-flex align-items-center mb-2">
                                    <small class="text-muted">Kekuatan Kata Sandi:</small>
                                    <span class="badge badge-secondary ms-2" id="strength_badge">Lemah</span>
                                </div>
                                <div class="progress" style="height: 5px;">
                                    <div class="progress-bar" id="strength_bar" role="progressbar" style="width: 0%"></div>
                                </div>
                            </div>

                            <!-- Confirm Password -->
                            <div class="fv-row mb-4">
                                <label class="d-flex align-items-center fs-5 fw-semibold mb-2">Konfirmasi Kata Sandi Baru <span class="ms-1 fs-8 fw-bold text-danger">*</span></label>
                                <div class="position-relative">
                                    <input type="password" name="confirm_password" class="form-control form-control-solid form-control-lg" required />
                                    <span class="btn btn-sm btn-icon position-absolute translate-middle top-50 end-0 me-n2" data-toggle-password>
                                        <i class="ki-duotone ki-eye-slash fs-1"><span class="path1"></span><span class="path2"></span></i>
                                        <i class="ki-duotone ki-eye d-none fs-1"><span class="path1"></span><span class="path2"></span></i>
                                    </span>
                                </div>
                            </div>

                            <!-- Requirements -->
                            <div class="mb-8 p-4 bg-light rounded">
                                <p class="fw-semibold mb-3">Syarat Kata Sandi:</p>
                                <ul class="list-unstyled">
                                    <li class="mb-2">
                                        <i class="ki-duotone ki-square fs-3 me-2" id="req-length"><span class="path1"></span><span class="path2"></span></i>
                                        <span>Minimal 8 karakter</span>
                                    </li>
                                    <li class="mb-2">
                                        <i class="ki-duotone ki-square fs-3 me-2" id="req-upper"><span class="path1"></span><span class="path2"></span></i>
                                        <span>Minimal 1 huruf besar (A-Z)</span>
                                    </li>
                                    <li class="mb-2">
                                        <i class="ki-duotone ki-square fs-3 me-2" id="req-lower"><span class="path1"></span><span class="path2"></span></i>
                                        <span>Minimal 1 huruf kecil (a-z)</span>
                                    </li>
                                    <li>
                                        <i class="ki-duotone ki-square fs-3 me-2" id="req-number"><span class="path1"></span><span class="path2"></span></i>
                                        <span>Minimal 1 angka (0-9) atau simbol</span>
                                    </li>
                                </ul>
                            </div>

                            <!-- Submit -->
                            <div class="d-grid mb-10">
                                <button type="submit" id="kt_reset_password_submit" class="btn btn-primary">
                                    <span class="indicator-label">Reset Kata Sandi</span>
                                    <span class="indicator-progress">
                                        <span class="spinner-border spinner-border-sm align-middle ms-2"></span>
                                    </span>
                                </button>
                            </div>

                            <!-- Back to Login -->
                            <div class="text-gray-500 text-center fw-semibold fs-6">
                                <a href="<?= base_url('auth/login') ?>" class="link-primary">Kembali ke Masuk</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="<?= base_url('assets/plugins/global/plugins.bundle.js') ?>"></script>
    <script src="<?= base_url('assets/js/scripts.bundle.js') ?>"></script>

    <script>
        $(document).ready(function() {
            // Toggle password visibility
            $('[data-toggle-password]').click(function() {
                const input = $(this).siblings('input');
                const type = input.attr('type') === 'password' ? 'text' : 'password';
                input.attr('type', type);
                $(this).find('i').toggleClass('d-none');
            });

            // Password strength checker
            $('input[name="password"]').on('keyup', function() {
                const password = $(this).val();
                let strength = 0;

                // Length
                if (password.length >= 8) {
                    strength += 25;
                    $('#req-length').removeClass('text-muted').addClass('text-success');
                } else {
                    $('#req-length').removeClass('text-success').addClass('text-muted');
                }

                // Uppercase
                if (/[A-Z]/.test(password)) {
                    strength += 25;
                    $('#req-upper').removeClass('text-muted').addClass('text-success');
                } else {
                    $('#req-upper').removeClass('text-success').addClass('text-muted');
                }

                // Lowercase
                if (/[a-z]/.test(password)) {
                    strength += 25;
                    $('#req-lower').removeClass('text-muted').addClass('text-success');
                } else {
                    $('#req-lower').removeClass('text-success').addClass('text-muted');
                }

                // Number or symbol
                if (/[0-9!@#$%^&*]/.test(password)) {
                    strength += 25;
                    $('#req-number').removeClass('text-muted').addClass('text-success');
                } else {
                    $('#req-number').removeClass('text-success').addClass('text-muted');
                }

                // Update bar
                $('#strength_bar').css('width', strength + '%');

                // Update badge
                let badge_class = '';
                let badge_text = '';
                if (strength < 25) {
                    badge_class = 'badge-danger';
                    badge_text = 'Sangat Lemah';
                } else if (strength < 50) {
                    badge_class = 'badge-warning';
                    badge_text = 'Lemah';
                } else if (strength < 75) {
                    badge_class = 'badge-info';
                    badge_text = 'Sedang';
                } else {
                    badge_class = 'badge-success';
                    badge_text = 'Kuat';
                }

                $('#strength_badge').attr('class', 'badge ' + badge_class).text(badge_text);
            });
        });
    </script>
</body>

</html>