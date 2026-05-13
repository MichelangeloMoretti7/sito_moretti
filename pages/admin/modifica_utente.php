<?php
require_once '../../includes/auth.php';
require_once '../../config/db.php';

richiediAdmin();

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) { header('Location: utenti.php'); exit; }

$stmt = $pdo->prepare("SELECT id, nome, email, ruolo_id FROM utenti WHERE id = ?");
$stmt->execute([$id]);
$utente = $stmt->fetch();
if (!$utente) { header('Location: utenti.php'); exit; }

$errore = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome     = trim($_POST['nome']     ?? '');
    $email    = trim($_POST['email']    ?? '');
    $ruolo_id = (int)($_POST['ruolo_id'] ?? 2);

    if (empty($nome) || empty($email)) {
        $errore = 'Nome ed email sono obbligatori.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errore = 'Email non valida.';
    } else {
        $check = $pdo->prepare("SELECT id FROM utenti WHERE email = ? AND id != ?");
        $check->execute([$email, $id]);
        if ($check->fetch()) {
            $errore = 'Email già usata da un altro utente.';
        } else {
            $stmt = $pdo->prepare("UPDATE utenti SET nome = ?, email = ?, ruolo_id = ? WHERE id = ?");
            $stmt->execute([$nome, $email, $ruolo_id, $id]);
            $_SESSION['successo'] = 'Utente aggiornato con successo.';
            header('Location: utenti.php');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifica Utente — Admin</title>
    <link rel="stylesheet" href="../../assets/style.css">
</head>
<body>

<nav>
    <span class="logo"> Area Admin</span>
    <div><a href="utenti.php">← Torna alla lista utenti</a></div>
</nav>

<div class="container" style="max-width:480px;">
    <h1> Modifica Utente #<?= $id ?></h1>

    <?php if ($errore): ?>
        <div class="messaggio messaggio-errore"><?= sicuro($errore) ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="form-group">
            <label for="nome">Nome completo</label>
            <input type="text" id="nome" name="nome"
                   value="<?= sicuro($_POST['nome'] ?? $utente['nome']) ?>" required>
        </div>
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email"
                   value="<?= sicuro($_POST['email'] ?? $utente['email']) ?>" required>
        </div>
        <div class="form-group">
            <label for="ruolo_id">Ruolo</label>
            <select id="ruolo_id" name="ruolo_id"
                    style="width:100%;padding:.5rem .75rem;border:1px solid #d1d5db;border-radius:6px;font-size:1rem;">
                <option value="2" <?= $utente['ruolo_id'] == 2 ? 'selected' : '' ?>>Utente</option>
                <option value="1" <?= $utente['ruolo_id'] == 1 ? 'selected' : '' ?>>Admin</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primario" style="width:100%;margin-top:.5rem;">
            Salva modifiche
        </button>
    </form>
</div>
</body>
</html>