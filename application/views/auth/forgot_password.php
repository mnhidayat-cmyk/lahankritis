<?php
defined('BASEPATH') or exit('No direct script access allowed');
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <base href="../../../" />
    <title>Lupa Kata Sandi - Lahan Kritis</title>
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
                        <form class="form w-100" method="post" id="forgot_password_form" action="<?= base_url('auth/forgot_password') ?>">
                            <!-- Heading -->
                            <div class="text-center mb-11">
                                <h1 class="text-gray-900 fw-bolder mb-3">Lupa Kata Sandi?</h1>
                                <div class="text-gray-500 fw-semibold fs-6">
                                    Masukkan email atau username Anda untuk menerima link pemulihan kata sandi
                                </div>
                            </div>

                            <!-- Alerts -->
                            <?php if ($this->session->flashdata('success')): ?>
                                <div class="alert alert-success mb-4" role="alert">
                                    <i class="ki-duotone ki-check-circle fs-2"><span class="path1"></span><span class="path2"></span></i>
                                    <div class="d-flex flex-column">
                                        <h4 class="mb-1 text-success">Berhasil</h4>
                                        <span><?= $this->session->flashdata('success') ?></span>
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

                            <!-- Email/Username -->
                            <div class="fv-row mb-4">
                                <label class="d-flex align-items-center fs-5 fw-semibold mb-2">Email atau Username <span class="ms-1 fs-8 fw-bold text-danger">*</span></label>
                                <input type="text" name="user_key" class="form-control form-control-solid form-control-lg"
                                    value="<?= set_value('user_key') ?>" required />
                                <small class="text-muted d-block mt-2">Masukkan email atau username yang terdaftar</small>
                            </div>

                            <!-- Submit -->
                            <div class="d-grid mb-10">
                                <button type="submit" id="kt_password_reset_submit" class="btn btn-primary">
                                    <span class="indicator-label">Kirim Link Pemulihan</span>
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
</body>

</html>