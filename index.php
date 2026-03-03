<?php
session_start();
include 'connexion.php';

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$req = "SELECT * FROM marche ORDER BY id_marche DESC";
$result = mysqli_query($connexion, $req);
$markets = [];
$totalCapacite = 0;
$withPhone = 0;

while ($row = mysqli_fetch_assoc($result)) {
    $markets[] = $row;
    $totalCapacite += (int)$row['capacite'];
    if (trim((string)$row['telephone']) !== '') {
        $withPhone++;
    }
}

$marketCount = count($markets);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des Marches</title>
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
        <a href="create.php" class="btn-market btn-market-primary">Nouveau marche</a>
    </div>
</nav>

<div class="market-shell">
    <section class="market-hero fade-in" style="--delay: 0.03s;">
        <div class="market-hero-top">
            <div>
                <h1>Marches du Benin</h1>
                <p>Catalogue des marches locaux, capacites, adresses et contacts.</p>
            </div>
            <a href="create.php" class="btn-market btn-market-light">Ajouter un marche</a>
        </div>

        <div class="market-kpis">
            <article class="kpi">
                <div class="kpi-value"><?php echo $marketCount; ?></div>
                <div class="kpi-label">Marches enregistres</div>
            </article>
            <article class="kpi">
                <div class="kpi-value"><?php echo $totalCapacite; ?></div>
                <div class="kpi-label">Capacite totale</div>
            </article>
            <article class="kpi">
                <div class="kpi-value"><?php echo $withPhone; ?></div>
                <div class="kpi-label">Avec contact telephonique</div>
            </article>
        </div>
    </section>

    <?php if ($marketCount > 0): ?>
    <div class="market-grid">
        <?php foreach($markets as $index => $row): ?>
            <?php
                $cap = (int)$row['capacite'];
                $capacityClass = 'capacity-small';
                $capacityLabel = 'Petit marche';
                if ($cap >= 500) {
                    $capacityClass = 'capacity-large';
                    $capacityLabel = 'Grand marche';
                } elseif ($cap >= 200) {
                    $capacityClass = 'capacity-medium';
                    $capacityLabel = 'Marche moyen';
                }
                $delay = number_format(0.08 + ($index * 0.05), 2, '.', '') . 's';
            ?>
            <article class="market-card fade-in" style="--delay: <?php echo $delay; ?>;">
                <img
                    src="<?php echo htmlspecialchars($row['image'] ?: 'img/affiche.PNG', ENT_QUOTES, 'UTF-8'); ?>"
                    class="market-image"
                    alt="Image de <?php echo htmlspecialchars($row['nom_marche'], ENT_QUOTES, 'UTF-8'); ?>"
                >

                <div class="market-card-body">
                    <h3><?php echo htmlspecialchars($row['nom_marche'], ENT_QUOTES, 'UTF-8'); ?></h3>
                    <span class="capacity-chip <?php echo $capacityClass; ?>"><?php echo $capacityLabel; ?></span>
                    <p class="market-desc"><?php echo htmlspecialchars($row['description'], ENT_QUOTES, 'UTF-8'); ?></p>

                    <div class="market-meta">
                        <div><strong>Capacite:</strong> <?php echo $cap; ?> places</div>
                        <div><strong>Adresse:</strong> <?php echo htmlspecialchars($row['adresse'], ENT_QUOTES, 'UTF-8'); ?></div>
                        <div><strong>Telephone:</strong> <?php echo htmlspecialchars($row['telephone'], ENT_QUOTES, 'UTF-8'); ?></div>
                    </div>

                    <div class="market-actions">
                        <a href="modifier.php?id=<?php echo (int)$row['id_marche']; ?>" class="btn-outline-market">Modifier</a>

                        <form action="supprimer.php" method="POST" onsubmit="return confirm('Voulez-vous vraiment supprimer ce marche ?');">
                            <input type="hidden" name="id" value="<?php echo (int)$row['id_marche']; ?>">
                            <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                            <button type="submit" class="btn-danger-market">Supprimer</button>
                        </form>
                    </div>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
    <?php else: ?>
    <section class="empty-state fade-in" style="--delay: 0.08s;">
        <h2>Aucun marche enregistre</h2>
        <p>Commence par ajouter ton premier marche pour remplir le catalogue.</p>
    </section>
    <?php endif; ?>
</div>
</body>
</html>
