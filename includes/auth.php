<?php
require_once __DIR__ . '/security.php';
require_once __DIR__ . '/../koneksi.php';
auto_login_remember($conn);

function current_role(): string {
    return $_SESSION['role'] ?? '';
}

function is_admin(): bool {
    return current_role() === 'admin';
}

function is_ticket_manager(): bool {
    return current_role() === 'ticket_manager';
}

function is_staff(): bool {
    return in_array(current_role(), ['admin', 'ticket_manager'], true);
}

function get_dashboard_url(string $basePrefix = '../'): string {
    if (is_admin()) {
        return $basePrefix . 'admin/index.php';
    }
    if (is_ticket_manager()) {
        return $basePrefix . 'ticket_manager/index.php';
    }
    return $basePrefix . 'index.php';
}

function require_login(string $loginPath = '../login.php'): void {
    if (!isset($_SESSION['id_pengguna'])) {
        header("Location: $loginPath");
        exit;
    }
}

function require_roles(array $allowedRoles, string $loginPath = '../login.php', string $basePrefix = '../'): void {
    require_login($loginPath);

    $role = current_role();
    if (!in_array($role, $allowedRoles, true)) {
        http_response_code(403);
        $backUrl = htmlspecialchars(get_dashboard_url($basePrefix), ENT_QUOTES, 'UTF-8');
        $cssUrl = htmlspecialchars($basePrefix . 'assets/css/page-transition.css', ENT_QUOTES, 'UTF-8');
        $jsUrl = htmlspecialchars($basePrefix . 'assets/js/page-transition.js', ENT_QUOTES, 'UTF-8');
        die("<!DOCTYPE html>
<html lang='id'>
<head>
<meta charset='UTF-8'>
<meta name='viewport' content='width=device-width, initial-scale=1.0'>
<title>Akses Ditolak - TICKETIN</title>
<style>
* { box-sizing: border-box; font-family: Arial, sans-serif; }
body { margin: 0; min-height: 100vh; display: grid; place-items: center; padding: 20px; background: #080b16; color: #f8f9ff; }
.box { max-width: 460px; width: 100%; background: #131a2c; border: 1px solid #343b5c; border-radius: 16px; padding: 32px; text-align: center; }
h2 { color: #ff7b8b; margin-top: 0; margin-bottom: 12px; }
p { color: #969db4; line-height: 1.6; margin-bottom: 24px; }
a { display: inline-block; padding: 12px 22px; border-radius: 9px; background: linear-gradient(110deg, #8064e9, #4778ed); color: #fff; text-decoration: none; font-weight: bold; font-size: 14px; }
</style>
<link rel='stylesheet' href='{$cssUrl}'>
</head>
<body>
<div class='box'>
    <h2>Akses Ditolak (403)</h2>
    <p>Anda tidak memiliki hak akses untuk membuka halaman ini sesuai role akun Anda.</p>
    <a href='{$backUrl}'>← Kembali ke Dashboard</a>
</div>
<script src='{$jsUrl}' defer></script>
</body>
</html>");
    }
}
?>
