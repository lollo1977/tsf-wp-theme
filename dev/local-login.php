<?php
add_action('login_init', function () {
    if (getenv('TSF_LOCAL_PASSWORDLESS') !== '1'
        || wp_parse_url(home_url(), PHP_URL_HOST) !== 'localhost'
        || $_SERVER['REQUEST_METHOD'] !== 'GET'
        || ($_GET['action'] ?? 'login') !== 'login'
        || isset($_GET['interim-login'])
        || isset($_GET['loggedout'])) {
        return;
    }

    $user = get_user_by('login', 'editorial') ?: get_user_by('login', 'redazione');
    if (!$user) {
        return;
    }

    $redirect_to = $_GET['redirect_to'] ?? '';
    wp_set_auth_cookie($user->ID);
    do_action('wp_login', $user->user_login, $user);
    wp_safe_redirect(is_string($redirect_to) && $redirect_to !== '' ? wp_unslash($redirect_to) : admin_url());
    exit;
});

