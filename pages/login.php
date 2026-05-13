<?php
require_once '../includes/auth.php';
require_once '../config/db.php';

if (utenteLoggato()) { header('Location: dashboard.php'); exit; }

$errore = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email']    ?? '');
    $password = trim($_POST['password'] ?? '');

    if (empty($email) || empty($password)) {
        $errore = 'Inserisci email e password.';
    } else {
        $stmt = $pdo->prepare("
            SELECT u.id, u.nome, u.email, u.password_hash, r.nome AS ruolo
            FROM utenti u
            JOIN ruoli r ON u.ruolo_id = r.id
            WHERE u.email = ?
        ");
        $stmt->execute([$email]);
        $utente = $stmt->fetch();

        if ($utente && password_verify($password, $utente['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['utente_id']   = $utente['id'];
            $_SESSION['utente_nome'] = $utente['nome'];
            $_SESSION['ruolo']       = $utente['ruolo'];

            if ($utente['ruolo'] === 'admin') {
                header('Location: admin/utenti.php');
            } else {
                header('Location: dashboard.php');
            }
            exit;
        } else {
            $errore = 'Email o password non corretti.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Volontariato</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<div class="login-wrapper">
    <div class="login-card">
        <h2>❤️ Volontariato</h2>

        <?php if ($errore): ?>
            <div class="messaggio messaggio-errore"><?= sicuro($errore) ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email"
                    value="<?= sicuro($_POST['email'] ?? '') ?>"
                    placeholder="mario@email.it" required autocomplete="email">
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password"
                    placeholder="La tua password" required autocomplete="current-password">
            </div>
            <button type="submit" class="btn btn-primario" style="width:100%;margin-top:.5rem;">
                Accedi
            </button>
        </form>

        <p class="testo-centro mt-2" style="font-size:.9rem;color:#6b7280;">
            Non hai un account? <a href="registrazione.php">Registrati qui</a>
        </p>
    </div>
</div>
</body>
</html>