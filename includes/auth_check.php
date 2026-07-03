<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['user_id']) || !isset($_SESSION['ruolo'])) {
    session_unset();
    session_destroy();
    header("Location: /login.php");
    exit();
}
