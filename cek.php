<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['namauser'])) {
    echo "Anda belum login";
    exit;
}
?>