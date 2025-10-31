<?php
session_start();

// Alleen admin mag deze pagina gebruiken
if (!isset($_SESSION['username']) || strtolower($_SESSION['username']) !== 'admin') {
    header("Location: login.php");
    exit();
}

include 'db_connect.php';

$error = "";

// Formulier verzonden → nieuw recept toevoegen
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $titel = $_POST['titel'];
    $beschrijving = $_POST['beschrijving'];
    $duur = $_POST['duur'];
    $kcal = $_POST['kcal'];
    $categorie_id = $_POST['categorie_id'];
    $country_id = $_POST['country_id'];
    $image = $_POST['image'];

    $stmt = $conn->prepare("INSERT INTO gerechten (titel, beschrijving, duur, Kcal, categorie_id, country_id, image) 
                            VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssiiiis", $titel, $beschrijving, $duur, $kcal, $categorie_id, $country_id, $image);

    if ($stmt->execute()) {
        header("Location: admin.php");
        exit();
    } else {
        $error = "Er is iets misgegaan bij het toevoegen.";
    }

    $stmt->close();
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Nieuw Recept Toevoegen</title>
    <style>
        body { font-family: 'Inter', sans-serif; background:#f7f7f7; margin:0; padding:0; }
        .container { max-width:900px; margin:40px auto; background:white; padding:30px; border-radius:12px; box-shadow:0 8px 20px rgba(0,0,0,0.05); }
        h1 { margin-bottom:20px; color:#333; }
        label { font-weight:600; display:block; margin-top:12px; }
        input[type="text"], input[type="number"], textarea { width:100%; padding:10px 12px; margin-top:6px; border-radius:8px; border:1px solid #ccc; font-size:15px; }
        textarea { min-height:120px; resize:vertical; }
        button { margin-top:20px; padding:12px 20px; border:none; background:#d35400; color:white; border-radius:8px; font-size:16px; cursor:pointer; transition:0.3s; }
        button:hover { background:#e67e22; }
        .back-link { display:inline-block; margin-top:15px; color:#d35400; text-decoration:none; font-weight:500; }
        .back-link:hover { text-decoration:underline; }
        .error { color:red; font-weight:bold; margin-top:15px; }
    </style>
</head>
<body>

<div class="container">
    <h1>Nieuw Recept Toevoegen</h1>

    <?php if (!empty($error)) : ?>
        <p class="error"><?= htmlspecialchars($error); ?></p>
    <?php endif; ?>

    <form method="POST">
        <label for="titel">Titel</label>
        <input type="text" id="titel" name="titel" required>

        <label for="beschrijving">Beschrijving</label>
        <textarea id="beschrijving" name="beschrijving" required></textarea>

        <label for="duur">Duur (minuten)</label>
        <input type="number" id="duur" name="duur" required>

        <label for="kcal">Kcal</label>
        <input type="number" id="kcal" name="kcal" required>

        <label for="categorie_id">Categorie ID</label>
        <input type="number" id="categorie_id" name="categorie_id" required>

        <label for="country_id">Land ID</label>
        <input type="number" id="country_id" name="country_id" required>

        <label for="image">Afbeelding (URL)</label>
        <input type="text" id="image" name="image" required>

        <button type="submit">➕ Toevoegen</button>
    </form>

    <a href="admin.php" class="back-link">← Terug naar admin</a>
</div>

</body>
</html>

