<?php
session_start();

// Alleen admin mag deze pagina gebruiken
if (!isset($_SESSION['username']) || strtolower($_SESSION['username']) !== 'admin') {
    header("Location: login.php");
    exit();
}

include 'db_connect.php';

if (!isset($_GET['id'])) {
    die("Geen ID opgegeven!");
}

$id = (int)$_GET['id'];

// Ophalen van het recept
$stmt = $conn->prepare("SELECT * FROM gerechten WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$recept = $result->fetch_assoc();
$stmt->close();

if (!$recept) {
    die("Recept niet gevonden!");
}

// Formulier verzonden → update uitvoeren
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $titel = $_POST['titel'];
    $beschrijving = $_POST['beschrijving'];
    $duur = $_POST['duur'];
    $kcal = $_POST['kcal'];
    $categorie_id = $_POST['categorie_id'];
    $country_id = $_POST['country_id'];
    $image = $_POST['image'];

    $update = $conn->prepare("UPDATE gerechten 
                              SET titel=?, beschrijving=?, duur=?, Kcal=?, categorie_id=?, country_id=?, image=? 
                              WHERE id=?");
    $update->bind_param("ssiiiisi", $titel, $beschrijving, $duur, $kcal, $categorie_id, $country_id, $image, $id);
    $update->execute();
    $update->close();

    header("Location: admin.php");
    exit();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Bewerk Recept - <?= htmlspecialchars($recept['titel']); ?></title>
    <style>
        body { font-family:'Inter',sans-serif; background:#f7f7f7; margin:0; padding:0; }
        .container { max-width:900px; margin:40px auto; background:white; padding:30px; border-radius:12px; box-shadow:0 8px 20px rgba(0,0,0,0.05); }
        h1 { margin-bottom:20px; color:#333; }
        label { font-weight:600; display:block; margin-top:12px; }
        input[type="text"], input[type="number"], textarea { width:100%; padding:10px 12px; margin-top:6px; border-radius:8px; border:1px solid #ccc; font-size:15px; }
        textarea { min-height:120px; resize:vertical; }
        button { margin-top:20px; padding:12px 20px; border:none; background:#d35400; color:white; border-radius:8px; font-size:16px; cursor:pointer; transition:0.3s; }
        button:hover { background:#e67e22; }
        .back-link { display:inline-block; margin-top:15px; color:#d35400; text-decoration:none; font-weight:500; }
        .back-link:hover { text-decoration:underline; }
    </style>
</head>
<body>

<div class="container">
    <h1>Bewerk: <?= htmlspecialchars($recept['titel']); ?></h1>

    <form method="POST">
        <label for="titel">Titel</label>
        <input type="text" id="titel" name="titel" value="<?= htmlspecialchars($recept['titel']); ?>" required>

        <label for="beschrijving">Beschrijving</label>
        <textarea id="beschrijving" name="beschrijving" required><?= htmlspecialchars($recept['beschrijving']); ?></textarea>

        <label for="duur">Duur (minuten)</label>
<input type="number" id="duur" name="duur" value="<?= htmlspecialchars($recept['duur']); ?>" required>
<span>min</span>


        <label for="kcal">Kcal</label>
        <input type="number" id="kcal" name="kcal" value="<?= htmlspecialchars($recept['Kcal']); ?>" required>

        <label for="categorie_id">Categorie ID</label>
        <input type="number" id="categorie_id" name="categorie_id" value="<?= htmlspecialchars($recept['categorie_id']); ?>" required>

        <label for="country_id">Land ID</label>
        <input type="number" id="country_id" name="country_id" value="<?= htmlspecialchars($recept['country_id']); ?>" required>

        <label for="image">Afbeelding (URL)</label>
        <input type="text" id="image" name="image" value="<?= htmlspecialchars($recept['image']); ?>" required>

        <button type="submit">💾 Opslaan</button>
    </form>

    <a href="admin.php" class="back-link">← Terug naar admin</a>
</div>

</body>
</html>
