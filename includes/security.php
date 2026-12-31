<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function is_https_request(): bool {
    if (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') {
        return true;
    }
    return (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
}

function csrf_token(): string {
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field(): string {
    return '<input type="hidden" name="csrf" value="' . htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') . '">';
}

function verify_csrf(?string $token): bool {
    $sessionToken = $_SESSION['csrf'] ?? '';
    if ($sessionToken === '' || !$token) {
        return false;
    }
    return hash_equals($sessionToken, $token);
}

function require_csrf_form(): void {
    if (!verify_csrf($_POST['csrf'] ?? null)) {
        http_response_code(403);
        die("Permintaan ditolak: Token CSRF tidak valid. Silakan muat ulang halaman.");
    }
}

function set_remember_cookie(mysqli $conn, int $userId): void {
    try {
        $selector = bin2hex(random_bytes(12));
        $validator = bin2hex(random_bytes(32));
        $tokenHash = hash('sha256', $validator);
        $expires = date('Y-m-d H:i:s', time() + 86400 * 30);

        $stmt = $conn->prepare('INSERT INTO remember_tokens (id_pengguna, selector, token_hash, expires_at) VALUES (?, ?, ?, ?)');
        if ($stmt) {
            $stmt->bind_param('isss', $userId, $selector, $tokenHash, $expires);
            $stmt->execute();
            $stmt->close();

            setcookie('ticketin_remember', $selector . ':' . $validator, [
                'expires'  => time() + 86400 * 30,
                'path'     => '/',
                'secure'   => is_https_request(),
                'httponly' => true,
                'samesite' => 'Lax',
            ]);
        }
    } catch (Throwable $e) {
        // Abaikan jika tabel remember_tokens belum ada
    }
}

function auto_login_remember(mysqli $conn): void {
    if (isset($_SESSION['id_pengguna'])) {
        return;
    }
    $raw = $_COOKIE['ticketin_remember'] ?? '';
    if ($raw === '' || strpos($raw, ':') === false) {
        return;
    }
    [$selector, $validator] = explode(':', $raw, 2);
    if ($selector === '' || $validator === '') {
        return;
    }

    try {
        $stmt = $conn->prepare('
            SELECT rt.id, rt.id_pengguna, rt.token_hash, p.nama, p.email, p.role
            FROM remember_tokens rt
            JOIN pengguna p ON rt.id_pengguna = p.id_pengguna
            WHERE rt.selector = ? AND rt.expires_at > NOW()
            LIMIT 1
        ');
        if (!$stmt) return;
        $stmt->bind_param('s', $selector);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if ($row && hash_equals($row['token_hash'], hash('sha256', $validator))) {
            session_regenerate_id(true);
            $_SESSION['id_pengguna'] = (int)$row['id_pengguna'];
            $_SESSION['nama'] = $row['nama'];
            $_SESSION['email'] = $row['email'];
            $_SESSION['role'] = $row['role'];

            // Rotate token
            $del = $conn->prepare('DELETE FROM remember_tokens WHERE id = ?');
            if ($del) {
                $del->bind_param('i', $row['id']);
                $del->execute();
                $del->close();
            }
            set_remember_cookie($conn, (int)$row['id_pengguna']);
        }
    } catch (Throwable $e) {
        // Abaikan error
    }
}

function clear_remember_cookie(mysqli $conn): void {
    $raw = $_COOKIE['ticketin_remember'] ?? '';
    if ($raw !== '' && strpos($raw, ':') !== false) {
        [$selector] = explode(':', $raw, 2);
        try {
            $del = $conn->prepare('DELETE FROM remember_tokens WHERE selector = ?');
            if ($del) {
                $del->bind_param('s', $selector);
                $del->execute();
                $del->close();
            }
        } catch (Throwable $e) {}
    }
    setcookie('ticketin_remember', '', [
        'expires'  => time() - 3600,
        'path'     => '/',
        'secure'   => is_https_request(),
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
}
?>
