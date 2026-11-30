<?php

require_once __DIR__ . '/../config/database.php';

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_set_cookie_params([
        'httponly' => true,
        'samesite' => 'Lax',
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'
    ]);

    session_start();
}

/* =========================================
   GENERAL HELPER FUNCTIONS
========================================= */

function e($v): string {
    return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
}

function csrf_token(): string {

    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf'];
}

function csrf_check(): void {

    if (
        $_SERVER['REQUEST_METHOD'] === 'POST' &&
        !hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')
    ) {
        http_response_code(419);
        exit('Invalid request token. Please go back and try again.');
    }
}

function flash(string $message, string $type = 'success'): void {
    $_SESSION['flash'] = [$message, $type];
}

function show_flash(): void {

    if (!empty($_SESSION['flash'])) {

        [$m, $t] = $_SESSION['flash'];

        echo '<div class="alert alert-' . e($t) .
            ' alert-dismissible fade show" role="alert">' .
            e($m) .
            '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>' .
            '</div>';

        unset($_SESSION['flash']);
    }
}

/* =========================================
   AUTHENTICATION FUNCTIONS
========================================= */

function customer_only(): void {

    if (empty($_SESSION['customer_id'])) {
        header('Location: ' . BASE_URL . '/auth/customer_login.php');
        exit;
    }
}

function admin_only(): void {

    if (empty($_SESSION['admin_id'])) {
        header('Location: ' . BASE_URL . '/auth/admin_login.php');
        exit;
    }
}

function redirect(string $path): never {

    header('Location: ' . BASE_URL . '/' . $path);
    exit;
}

/* =========================================
   NAVIGATION LINK FUNCTION
========================================= */

function nav_link(string $path, string $label, string $current): void {

    $active = $current === $path;

    echo '<a class="site-nav__link' .
        ($active ? ' is-active' : '') .
        '" href="' . BASE_URL . '/' . e($path) . '"' .
        ($active ? ' aria-current="page"' : '') .
        '>' . e($label) . '</a>';
}

/* =========================================
   PAGE HEADER
========================================= */

function page_header(string $title): void {

    // Admin takes priority if both session keys exist.
    $isAdmin = !empty($_SESSION['admin_id']);

    $isCustomer = !$isAdmin && !empty($_SESSION['customer_id']);

    $current = basename(
        parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?: ''
    );

    $roleLabel = $isAdmin
        ? 'Administration'
        : ($isCustomer ? 'My account' : 'Rewards portal');

    ?>

    <!doctype html>
    <html lang="en">

    <head>

        <meta charset="utf-8">

        <meta name="viewport" content="width=device-width, initial-scale=1">

        <meta name="theme-color" content="#101c35">

        <title>
            <?= e($title) ?> | <?= e(APP_NAME) ?>
        </title>

        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
            rel="stylesheet"
        >

        <link
            href="<?= e(BASE_URL) ?>/assets/css/style.css?v=4"
            rel="stylesheet"
        >

    </head>

    <body>

        <a class="skip-link" href="#main-content">
            Skip to content
        </a>

        <!-- HEADER -->

        <header class="site-header">

            <div class="site-header__inner">

                <a
                    class="brand"
                    href="<?= e(BASE_URL) ?>/"
                    aria-label="Factory Rewards home"
                >

                    <span class="brand__mark">FR</span>

                    <span class="brand__text">

                        <strong>Factory Rewards</strong>

                        <small><?= e($roleLabel) ?></small>

                    </span>

                </a>

                <!-- MOBILE MENU BUTTON -->

                <button
                    class="nav-toggle"
                    type="button"
                    aria-expanded="false"
                    aria-controls="primary-navigation"
                    aria-label="Open navigation"
                >

                    <span></span>
                    <span></span>
                    <span></span>

                </button>

                <!-- NAVIGATION -->

                <nav
                    class="site-nav"
                    id="primary-navigation"
                    aria-label="Main navigation"
                >

                    <?php if ($isAdmin): ?>

                        <?php nav_link('admin/dashboard.php', 'Overview', $current); ?>

                        <?php nav_link('admin/products.php', 'Products', $current); ?>

                        <?php nav_link('admin/qr_codes.php', 'QR codes', $current); ?>

                        <?php nav_link('admin/rewards.php', 'Rewards', $current); ?>

                        <?php nav_link('admin/customers.php', 'Customers', $current); ?>

                        <?php nav_link('admin/reports.php', 'Reports', $current); ?>

                        <a
                            class="site-nav__link site-nav__logout"
                            href="<?= e(BASE_URL) ?>/auth/logout.php"
                        >
                            Sign out
                        </a>

                    <?php elseif ($isCustomer): ?>

                        <?php nav_link('customer/dashboard.php', 'Overview', $current); ?>

                        <?php nav_link('customer/scan.php', 'Scan QR', $current); ?>

                        <?php nav_link('customer/rewards.php', 'Rewards', $current); ?>

                        <?php nav_link('customer/history.php', 'Points history', $current); ?>

                        <a
                            class="site-nav__link site-nav__logout"
                            href="<?= e(BASE_URL) ?>/auth/logout.php"
                        >
                            Sign out
                        </a>

                    <?php else: ?>

                        <a
                            class="site-nav__link<?= str_ends_with($current, 'index.php') || $current === '' ? ' is-active' : '' ?>"
                            href="<?= e(BASE_URL) ?>/"
                        >
                            Home
                        </a>

                        <a
                            class="site-nav__link"
                            href="<?= e(BASE_URL) ?>/auth/customer_login.php"
                        >
                            Customer login
                        </a>

                        <a
                            class="site-nav__link site-nav__cta"
                            href="<?= e(BASE_URL) ?>/auth/customer_register.php"
                        >
                            Create account
                        </a>

                        <a
                            class="site-nav__link site-nav__muted"
                            href="<?= e(BASE_URL) ?>/auth/admin_login.php"
                        >
                            Admin
                        </a>

                    <?php endif; ?>

                </nav>

            </div>

        </header>

        <!-- MAIN CONTENT -->

        <main class="page-shell" id="main-content">

            <div class="page-content">

                <?php show_flash(); ?>

    <?php
}

/* =========================================
   PAGE FOOTER
========================================= */

function page_footer(): void {
    ?>

            </div>
        </main>

        <!-- FOOTER -->

        <footer class="site-footer">

            <div class="footer-container">

                <div class="footer-brand">

                    <div class="footer-logo">
                        FR
                    </div>

                    <div>

                        <h3>Factory Rewards</h3>

                        <p>Rewards Portal</p>

                    </div>

                </div>

                <div class="footer-message">

                    <p>
                        Every scan brings you closer to a reward.
                    </p>

                </div>

                <div class="footer-bottom">

                    &copy; <?= date('Y') ?> Factory Rewards.
                    All rights reserved.

                </div>

            </div>

        </footer>

        <!-- MOBILE NAVIGATION SCRIPT -->

        <script>

            document.addEventListener('DOMContentLoaded', function () {

                const toggle = document.querySelector('.nav-toggle');
                const navigation = document.querySelector('.site-nav');

                if (!toggle || !navigation) {
                    return;
                }

                toggle.addEventListener('click', function () {

                    const isOpen =
                        toggle.getAttribute('aria-expanded') === 'true';

                    toggle.setAttribute(
                        'aria-expanded',
                        String(!isOpen)
                    );

                    toggle.setAttribute(
                        'aria-label',
                        isOpen ? 'Open navigation' : 'Close navigation'
                    );

                    navigation.classList.toggle('is-open', !isOpen);

                });

                navigation.querySelectorAll('a').forEach(function (link) {

                    link.addEventListener('click', function () {

                        toggle.setAttribute('aria-expanded', 'false');

                        toggle.setAttribute(
                            'aria-label',
                            'Open navigation'
                        );

                        navigation.classList.remove('is-open');

                    });

                });

            });

        </script>

    </body>

    </html>

    <?php
}