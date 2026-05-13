<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function utenteLoggato(): bool {
    return isset($_SESSION['utente_id']);
}

function ruoloUtente(): string {
    return $_SESSION['ruolo'] ?? '';
}

function isAdmin(): bool {
    return ruoloUtente() === 'admin';
}

function richiediLogin(): void {
    if (!utenteLoggato()) {
        header('Location: ../pages/login.php');
        exit;
    }
}

function richiediAdmin(): void {
    richiediLogin();
    if (!isAdmin()) {
        $_SESSION['errore'] = 'Accesso negato.';
        header('Location: ../pages/dashboard.php');
        exit;
    }
}

function flashMessaggio(string $chiave): string {
    $msg = $_SESSION[$chiave] ?? '';
    unset($_SESSION[$chiave]);
    return $msg;
}

function sicuro(string $t): string {
    return htmlspecialchars($t, ENT_QUOTES, 'UTF-8');
}