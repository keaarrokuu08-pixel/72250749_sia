<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

define('BASE_URL', '/sia-72250749');

function redirect($url) {
    header("Location: " . $url);
    exit;
}

function e($data) {
    return htmlspecialchars($data ?? '', ENT_QUOTES, 'UTF-8');
}

function cek_login() {
    if (!isset($_SESSION['role'])) {
        redirect(BASE_URL . '/auth/login.php');
    }
}

function cek_role($role) {
    cek_login();

    $roles = is_array($role) ? $role : [$role];

    if (!in_array($_SESSION['role'], $roles)) {
        redirect(BASE_URL . '/index.php');
    }
}

function flash_message($pesan = null, $tipe = 'success') {
    if ($pesan !== null) {
        $_SESSION['flash'] = [
            'pesan' => $pesan,
            'tipe' => $tipe
        ];
        return;
    }

    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);

        echo '<div class="alert alert-' . e($flash['tipe']) . '">';
        echo e($flash['pesan']);
        echo '</div>';
    }
}

function format_tanggal($tanggal) {
    if (empty($tanggal)) {
        return '-';
    }

    return date('d-m-Y', strtotime($tanggal));
}

?>
