<?php
$serveur = "localhost";
$utilisateur = "root";
$mot_de_passe = "";
$base_de_donnees = "MarchesBenin";

$connexion = mysqli_connect($serveur, $utilisateur, $mot_de_passe);
if (!$connexion) {
    die("Connexion MySQL echouee : " . mysqli_connect_error());
}

mysqli_set_charset($connexion, "utf8mb4");

$dbSql = "CREATE DATABASE IF NOT EXISTS `$base_de_donnees` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
if (!mysqli_query($connexion, $dbSql)) {
    die("Creation base echouee : " . mysqli_error($connexion));
}

if (!mysqli_select_db($connexion, $base_de_donnees)) {
    die("Selection base echouee : " . mysqli_error($connexion));
}

$tableSql = "CREATE TABLE IF NOT EXISTS marche (
    id_marche INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nom_marche VARCHAR(150) NOT NULL,
    description TEXT NOT NULL,
    capacite INT UNSIGNED NOT NULL DEFAULT 0,
    adresse VARCHAR(255) DEFAULT '',
    telephone VARCHAR(30) DEFAULT '',
    image VARCHAR(255) DEFAULT '',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

if (!mysqli_query($connexion, $tableSql)) {
    die("Creation table echouee : " . mysqli_error($connexion));
}

function ensureColumn(mysqli $connexion, string $table, string $column, string $definition): void
{
    $tableSafe = mysqli_real_escape_string($connexion, $table);
    $columnSafe = mysqli_real_escape_string($connexion, $column);
    $check = mysqli_query($connexion, "SHOW COLUMNS FROM `$tableSafe` LIKE '$columnSafe'");

    if ($check && mysqli_num_rows($check) === 0) {
        $alterSql = "ALTER TABLE `$tableSafe` ADD COLUMN `$column` $definition";
        if (!mysqli_query($connexion, $alterSql)) {
            die("Ajout colonne '$column' echoue : " . mysqli_error($connexion));
        }
    }
}

ensureColumn($connexion, "marche", "adresse", "VARCHAR(255) DEFAULT ''");
ensureColumn($connexion, "marche", "telephone", "VARCHAR(30) DEFAULT ''");
ensureColumn($connexion, "marche", "image", "VARCHAR(255) DEFAULT ''");
?>
