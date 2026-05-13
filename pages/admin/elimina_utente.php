<?php
require_once '../../includes/auth.php';
require_once '../../config/db.php';

richiediAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: utenti.php');
    exit;
}

$id = (int)($_POST['id'] ?? 0);

if ($id <= 0 || $id === (int)$_SESSION['utente_id']) {
    $_SESSION['errore'] = 'Operazione non consentita.';
    header('Location: utenti.php');
    exit;
}

try {
    $pdo->beginTransaction();

    $stmt = $pdo->prepare("DELETE FROM donazioni WHERE utente_id = ?");
    $stmt->execute([$id]);

    $stmt = $pdo->prepare("DELETE FROM utenti WHERE id = ?");
    $stmt->execute([$id]);

    $pdo->commit();
    $_SESSION['successo'] = 'Utente e relative donazioni eliminati.';

} catch (Exception $e) {
    $pdo->rollBack();
    $_SESSION['errore'] = 'Errore durante l\'eliminazione. Riprova.';
}

header('Location: utenti.php');
exit;