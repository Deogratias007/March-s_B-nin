<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Creer un nouveau marche</title>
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
                    <h1>Nouveau marche</h1>
                    <p>Ajoute un marche avec ses informations principales.</p>
                </div>
                <a href="index.php" class="btn-market btn-market-light">Retour liste</a>
            </div>
        </section>

        <section class="market-panel fade-in" style="--delay: 0.08s;">
            <h2 class="panel-title">Formulaire de creation</h2>
            <form class="market-form" action="tr_create.php" method="POST" enctype="multipart/form-data">
                <div class="field">
                <label>Nom du marche *</label>
                <input type="text" name="nom_marche" placeholder="Nom du marche" maxlength="150" required>
            </div>

            <div class="field">
                <label>Description *</label>
                <textarea name="description" placeholder="Description du marche" required></textarea>
            </div>

            <div class="field">
                <label>Capacite du marche *</label>
                <input type="number" name="capacite" min="0" placeholder="Capacite du marche" required>
            </div>

            <div class="field">
                <label>Adresse</label>
                <input type="text" name="adresse" maxlength="255" placeholder="Adresse">
            </div>

            <div class="field">
                <label>Telephone</label>
                <input type="tel" name="telephone" maxlength="30" placeholder="Telephone">
            </div>

            <div class="field">
                <label>Image (jpg, jpeg, png, webp, gif - max 2MB)</label>
                <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp,.gif,image/*">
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
