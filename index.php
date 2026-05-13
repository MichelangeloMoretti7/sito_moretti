<?php
// index.php — Redirect automatico
require_once 'includes/auth.php';
if (utenteLoggato()) {
    header('Location: pages/dashboard.php');
} else {
    header('Location: pages/login.php');
}
exit;
