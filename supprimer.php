<?php
session_start();
include 'connexion.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit();
}

$id = (int)($_POST['id'] ?? 0);
$csrf = $_POST['csrf_token'] ?? '';

if ($id <= 0) {
    die("ID invalide.");
}

if (empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $csrf)) {
    die("Requete invalide (CSRF).");
}

$stmt = mysqli_prepare($connexion, "DELETE FROM marche WHERE id_marche = ?");
if (!$stmt) {
    die("Erreur preparation SQL : " . mysqli_error($connexion));
}

mysqli_stmt_bind_param($stmt, "i", $id);

if (!mysqli_stmt_execute($stmt)) {
    die("Erreur suppression : " . mysqli_stmt_error($stmt));
}

mysqli_stmt_close($stmt);
header("Location: index.php");
exit();
?>
