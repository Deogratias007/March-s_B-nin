<?php
include 'connexion.php';

if (!isset($_POST['submit'])) {
    header("Location: create.php");
    exit();
}

$nom = trim($_POST['nom_marche'] ?? '');
$desc = trim($_POST['description'] ?? '');
$cap = (int)($_POST['capacite'] ?? 0);
$adr = trim($_POST['adresse'] ?? '');
$tel = trim($_POST['telephone'] ?? '');

if ($nom === '' || $desc === '') {
    die("Les champs obligatoires sont manquants.");
}

$imgPath = '';

if (isset($_FILES['image']) && ($_FILES['image']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
    if ($_FILES['image']['error'] !== UPLOAD_ERR_OK) {
        die("Erreur upload image.");
    }

    if ($_FILES['image']['size'] > 2 * 1024 * 1024) {
        die("Image trop lourde (max 2MB).");
    }

    $allowedMime = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
        'image/gif' => 'gif'
    ];

    $tmpFile = $_FILES['image']['tmp_name'];
    $mime = mime_content_type($tmpFile);
    if (!isset($allowedMime[$mime])) {
        die("Type de fichier non autorise.");
    }

    $uploadDir = __DIR__ . '/img/uploads';
    if (!is_dir($uploadDir) && !mkdir($uploadDir, 0775, true)) {
        die("Impossible de creer le dossier d'upload.");
    }

    $fileName = 'marche_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $allowedMime[$mime];
    $targetAbsolute = $uploadDir . '/' . $fileName;
    $targetRelative = 'img/uploads/' . $fileName;

    if (!move_uploaded_file($tmpFile, $targetAbsolute)) {
        die("Echec de l'enregistrement de l'image.");
    }

    $imgPath = $targetRelative;
}

$sql = "INSERT INTO marche (nom_marche, description, capacite, adresse, telephone, image) VALUES (?, ?, ?, ?, ?, ?)";
$stmt = mysqli_prepare($connexion, $sql);

if (!$stmt) {
    die("Erreur preparation SQL : " . mysqli_error($connexion));
}

mysqli_stmt_bind_param($stmt, "ssisss", $nom, $desc, $cap, $adr, $tel, $imgPath);

if (!mysqli_stmt_execute($stmt)) {
    die("Erreur SQL : " . mysqli_stmt_error($stmt));
}

mysqli_stmt_close($stmt);
header("Location: index.php");
exit();
?>
