<?php
include 'connexion.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    die("ID invalide.");
}

$stmt = mysqli_prepare($connexion, "SELECT * FROM marche WHERE id_marche = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$row = mysqli_fetch_assoc($res);
mysqli_stmt_close($stmt);

if (!$row) {
    die("Marche introuvable.");
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier marche</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/market-theme.css">
</head>
<body class="market-body">
<nav class="market-nav">
    <div class="market-nav-inner">
        <a href="index.php" class="market-brand">
            <span class="market-logo">M</span>
            <span>Marches Benin</span>
        </a>
        <a href="index.php" class="btn-market btn-market-light">Retour liste</a>
    </div>
</nav>

<div class="market-shell">
    <section class="market-hero fade-in" style="--delay: 0.03s;">
        <div class="market-hero-top">
            <div>
                <h1>Edition du marche</h1>
                <p>Mets a jour les informations du marche selectionne.</p>
            </div>
            <a href="index.php" class="btn-market btn-market-light">Retour liste</a>
        </div>
    </section>

    <section class="market-panel fade-in" style="--delay: 0.08s;">
        <h2 class="panel-title">Modifier: <?php echo htmlspecialchars($row['nom_marche'], ENT_QUOTES, 'UTF-8'); ?></h2>
        <form class="market-form" action="tr_modifier.php" method="POST">
            <input type="hidden" name="id_marche" value="<?php echo (int)$row['id_marche']; ?>">

            <div class="field">
                <label>Nom du marche</label>
                <input type="text" name="nom_marche" maxlength="150" required value="<?php echo htmlspecialchars($row['nom_marche'], ENT_QUOTES, 'UTF-8'); ?>">
            </div>

            <div class="field">
                <label>Description</label>
                <textarea name="description" required><?php echo htmlspecialchars($row['description'], ENT_QUOTES, 'UTF-8'); ?></textarea>
            </div>

            <div class="field">
                <label>Capacite</label>
                <input type="number" name="capacite" min="0" value="<?php echo (int)$row['capacite']; ?>">
            </div>

            <div class="field">
                <label>Adresse</label>
                <input type="text" name="adresse" maxlength="255" value="<?php echo htmlspecialchars($row['adresse'], ENT_QUOTES, 'UTF-8'); ?>">
            </div>

            <div class="field">
                <label>Telephone</label>
                <input type="tel" name="telephone" maxlength="30" value="<?php echo htmlspecialchars($row['telephone'], ENT_QUOTES, 'UTF-8'); ?>">
            </div>

            <div class="form-actions">
                <a href="index.php" class="btn-market btn-market-light">Annuler</a>
                <button type="submit" name="submit" class="btn-market btn-market-primary">Enregistrer</button>
            </div>
        </form>
    </section>
</div>
</body>
</html>
