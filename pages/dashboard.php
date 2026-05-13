<?php
require_once '../includes/auth.php';
require_once '../config/db.php';

richiediLogin();

$msgSuccesso = flashMessaggio('successo');
$msgErrore   = flashMessaggio('errore');

$stmt = $pdo->query("
    SELECT p.id, p.titolo, p.descrizione, p.obiettivo, p.raccolto, p.fase, p.creato_il, u.nome AS autore
    FROM progetti p
    JOIN utenti u ON p.autore_id = u.id
    ORDER BY p.creato_il DESC
");
$progetti = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — Volontariato</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<nav>
    <span class="logo">❤️ Volontariato</span>
    <div>
        Ciao, <?= sicuro($_SESSION['utente_nome']) ?>
        <?php if (isAdmin()): ?>
            &nbsp;|&nbsp; <a href="admin/utenti.php">Area Admin</a>
        <?php endif; ?>
        &nbsp;|&nbsp; <a href="logout.php">Esci</a>
    </div>
</nav>

<div class="container">

    <?php if ($msgSuccesso): ?>
        <div class="messaggio messaggio-successo"><?= sicuro($msgSuccesso) ?></div>
    <?php endif; ?>
    <?php if ($msgErrore): ?>
        <div class="messaggio messaggio-errore"><?= sicuro($msgErrore) ?></div>
    <?php endif; ?>

    <h1>Progetti di volontariato</h1>

    <?php if (empty($progetti)): ?>
        <p>Nessun progetto disponibile al momento.</p>
    <?php endif; ?>

    <?php foreach ($progetti as $p): ?>
    <?php
        $percentuale = $p['obiettivo'] > 0
            ? min(100, round(($p['raccolto'] / $p['obiettivo']) * 100))
            : 0;
        $faseLabel = $p['fase'] > 1 ? ' — Fase ' . $p['fase'] : '';
    ?>
    <div class="card">
        <h3><?= sicuro($p['titolo']) ?><?= $faseLabel ?></h3>
        <p><?= nl2br(sicuro($p['descrizione'])) ?></p>

        <div class="progresso-wrapper">
            <div class="progresso-info">
                <span>Raccolti: <strong>€<?= number_format($p['raccolto'], 2, ',', '.') ?></strong></span>
                <span>
                    Obiettivo<?= $p['fase'] > 1 ? ' Fase ' . $p['fase'] : '' ?>:
                    <strong>€<?= number_format($p['obiettivo'], 2, ',', '.') ?></strong>
                </span>
            </div>
            <div class="progresso-barra">
                <div class="progresso-riempimento" style="width:<?= $percentuale ?>%;"></div>
            </div>
            <small class="progresso-percentuale"><?= $percentuale ?>% raggiunto</small>
        </div>

        <small class="testo-autore">Pubblicato da <?= sicuro($p['autore']) ?></small>

        <form method="POST" action="dona.php" class="form-donazione">
            <input type="hidden" name="progetto_id" value="<?= $p['id'] ?>">
            <input type="number" name="importo" min="1" max="9999" step="1"
                   placeholder="€ importo" required class="input-importo">
            <button type="submit" class="btn btn-primario">Dona ora</button>
        </form>
    </div>
    <?php endforeach; ?>

</div>
</body>
</html>