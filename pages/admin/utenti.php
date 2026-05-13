<?php
require_once '../../includes/auth.php';
require_once '../../config/db.php';

richiediAdmin();

$msgSuccesso = flashMessaggio('successo');
$msgErrore   = flashMessaggio('errore');

$stmt = $pdo->query("
    SELECT u.id, u.nome, u.email, r.nome AS ruolo, u.creato_il
    FROM utenti u
    JOIN ruoli r ON u.ruolo_id = r.id
    ORDER BY u.creato_il DESC
");
$utenti = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin — Gestione Utenti</title>
    <link rel="stylesheet" href="../../assets/style.css">
</head>
<body>

<nav>
    <span class="logo">Area Admin</span>
    <div>
        <?= sicuro($_SESSION['utente_nome']) ?>
        &nbsp;|&nbsp; <a href="../dashboard.php">Dashboard</a>
        &nbsp;|&nbsp; <a href="../logout.php">Esci</a>
    </div>
</nav>

<div class="container">
    <h1>Gestione Utenti</h1>

    <?php if ($msgSuccesso): ?>
        <div class="messaggio messaggio-successo"><?= sicuro($msgSuccesso) ?></div>
    <?php endif; ?>
    <?php if ($msgErrore): ?>
        <div class="messaggio messaggio-errore"><?= sicuro($msgErrore) ?></div>
    <?php endif; ?>

    <div class="tabella-wrapper">
        <table class="tabella">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>Email</th>
                    <th>Ruolo</th>
                    <th>Registrato il</th>
                    <th>Azioni</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($utenti as $u): ?>
                <tr>
                    <td><?= $u['id'] ?></td>
                    <td><?= sicuro($u['nome']) ?></td>
                    <td><?= sicuro($u['email']) ?></td>
                    <td>
                        <span class="badge <?= $u['ruolo'] === 'admin' ? 'badge-admin' : 'badge-utente' ?>">
                            <?= sicuro($u['ruolo']) ?>
                        </span>
                    </td>
                    <td class="testo-data"><?= date('d/m/Y', strtotime($u['creato_il'])) ?></td>
                    <td>
                        <?php if ($u['id'] !== (int)$_SESSION['utente_id']): ?>
                            <div class="azioni">
                                <a href="modifica_utente.php?id=<?= $u['id'] ?>"
                                   class="btn btn-primario btn-sm">Modifica</a>
                                <form method="POST" action="elimina_utente.php"
                                      onsubmit="return confirm('Eliminare <?= sicuro($u['nome']) ?>?')">
                                    <input type="hidden" name="id" value="<?= $u['id'] ?>">
                                    <button type="submit" class="btn btn-pericolo btn-sm">
                                        Elimina
                                    </button>
                                </form>
                            </div>
                        <?php else: ?>
                            <em class="testo-tu">(tu)</em>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>