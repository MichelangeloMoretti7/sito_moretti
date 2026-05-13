<?php
require_once '../includes/auth.php';
require_once '../includes/email.php';
require_once '../config/db.php';

if (utenteLoggato()) { header('Location: dashboard.php'); exit; }

$errore = $successo = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome     = trim($_POST['nome']     ?? '');
    $email    = trim($_POST['email']    ?? '');
    $password = trim($_POST['password'] ?? '');
    $conferma = trim($_POST['conferma'] ?? '');

    if (empty($nome) || empty($email) || empty($password)) {
        $errore = 'Tutti i campi sono obbligatori.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errore = 'Inserisci un indirizzo email valido.';
    } elseif (strlen($password) < 8) {
        $errore = 'La password deve essere di almeno 8 caratteri.';
    } elseif ($password !== $conferma) {
        $errore = 'Le due password non coincidono.';
    } else {
        $stmt = $pdo->prepare("SELECT id FROM utenti WHERE email = ?");
        $stmt->execute([$email]);

        if ($stmt->fetch()) {
            $errore = 'Questa email è già registrata.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $pdo->prepare("
                INSERT INTO utenti (nome, email, password_hash, ruolo_id)
                VALUES (?, ?, ?, 2)
            ");
            $stmt->execute([$nome, $email, $hash]);

            inviaEmailBenvenuto($email, $nome);
            $successo = 'Registrazione completata! Ora puoi accedere.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrazione — Volontariato</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<div class="login-wrapper">
    <div class="login-card" style="max-width:450px;">
        <h2> Registrazione</h2>

        <?php if ($errore): ?>
            <div class="messaggio messaggio-errore"><?= sicuro($errore) ?></div>
        <?php endif; ?>

        <?php if ($successo): ?>
            <div class="messaggio messaggio-successo"><?= sicuro($successo) ?></div>
            <p class="testo-centro mt-2">
                <a href="login.php" class="btn btn-primario">Vai al Login</a>
            </p>
        <?php else: ?>
        <form method="POST" action="">
            <div class="form-group">
                <label for="nome">Nome completo</label>
                <input type="text" id="nome" name="nome"
                    value="<?= sicuro($_POST['nome'] ?? '') ?>"
                    placeholder="Mario Rossi" required>
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email"
                    value="<?= sicuro($_POST['email'] ?? '') ?>"
                    placeholder="mario@email.it" required>
            </div>
            <div class="form-group">
                <label for="password">Password <small style="color:#6b7280;">(min. 8 caratteri)</small></label>
                <input type="password" id="password" name="password" required>
            </div>
            <div class="form-group">
                <label for="conferma">Conferma password</label>
                <input type="password" id="conferma" name="conferma" required>
            </div>
            <button type="submit" class="btn btn-primario" style="width:100%;margin-top:.5rem;">
                Registrati
            </button>
        </form>
        <p class="testo-centro mt-2" style="font-size:.9rem;color:#6b7280;">
            Hai già un account? <a href="login.php">Accedi qui</a>
        </p>
        <?php endif; ?>
    </div>
</div>
</body>
</html>