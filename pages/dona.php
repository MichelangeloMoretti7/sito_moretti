<?php
require_once '../includes/auth.php';
require_once '../config/db.php';

richiediLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: dashboard.php');
    exit;
}

$progetto_id = (int)($_POST['progetto_id'] ?? 0);
$importo     = (float)($_POST['importo']   ?? 0);

if ($progetto_id <= 0 || $importo <= 0) {
    $_SESSION['errore'] = 'Dati donazione non validi.';
    header('Location: dashboard.php');
    exit;
}

$stmt = $pdo->prepare("SELECT id, obiettivo, raccolto, fase FROM progetti WHERE id = ?");
$stmt->execute([$progetto_id]);
$progetto = $stmt->fetch();

if (!$progetto) {
    $_SESSION['errore'] = 'Progetto non trovato.';
    header('Location: dashboard.php');
    exit;
}

try {
    $pdo->beginTransaction();

    $stmt = $pdo->prepare("
        INSERT INTO donazioni (utente_id, progetto_id, importo)
        VALUES (?, ?, ?)
    ");
    $stmt->execute([$_SESSION['utente_id'], $progetto_id, $importo]);

    $nuovoRaccolto = $progetto['raccolto'] + $importo;

    $stmt = $pdo->prepare("UPDATE progetti SET raccolto = ? WHERE id = ?");
    $stmt->execute([$nuovoRaccolto, $progetto_id]);

    $msgExtra = '';
    if ($nuovoRaccolto >= $progetto['obiettivo']) {
        $nuovaFase      = $progetto['fase'] + 1;
        $nuovoObiettivo = ceil(($progetto['obiettivo'] * 1.20) / 500) * 500;

        $stmt = $pdo->prepare("UPDATE progetti SET obiettivo = ?, fase = ? WHERE id = ?");
        $stmt->execute([$nuovoObiettivo, $nuovaFase, $progetto_id]);

        $msgExtra = '  Goal raggiunto! Siamo ora alla Fase ' . $nuovaFase
                  . ': nuovo obiettivo €' . number_format($nuovoObiettivo, 2, ',', '.');
    }

    $pdo->commit();
    $_SESSION['successo'] = 'Grazie! Donazione di €'
        . number_format($importo, 2, ',', '.') . ' registrata.' . $msgExtra;

} catch (Exception $e) {
    $pdo->rollBack();
    $_SESSION['errore'] = 'Errore durante la donazione. Riprova.';
}

header('Location: dashboard.php');
exit;