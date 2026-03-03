<?php
include 'connexion.php';

if (!isset($_POST['submit'])) {
    header("Location: index.php");
    exit();
}

$id = (int)($_POST['id_marche'] ?? 0);
$nom = trim($_POST['nom_marche'] ?? '');
$desc = trim($_POST['description'] ?? '');
$cap = (int)($_POST['capacite'] ?? 0);
$adr = trim($_POST['adresse'] ?? '');
$tel = trim($_POST['telephone'] ?? '');

if ($id <= 0 || $nom === '' || $desc === '') {
    die("Donnees invalides.");
}

$sql = "UPDATE marche SET nom_marche = ?, description = ?, capacite = ?, adresse = ?, telephone = ? WHERE id_marche = ?";
$stmt = mysqli_prepare($connexion, $sql);

if (!$stmt) {
    die("Erreur preparation SQL : " . mysqli_error($connexion));
}

mysqli_stmt_bind_param($stmt, "ssissi", $nom, $desc, $cap, $adr, $tel, $id);

if (!mysqli_stmt_execute($stmt)) {
    die("Erreur SQL : " . mysqli_stmt_error($stmt));
}

mysqli_stmt_close($stmt);
header("Location: index.php");
exit();
?>
