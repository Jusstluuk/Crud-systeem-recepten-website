<?php
include 'db_connect.php';

if(!isset($_GET['id'])) {
    die('Geen gerecht opgegeven.');
}

$id = (int)$_GET['id'];

$sql = "SELECT g.id, g.titel AS title, g.beschrijving AS description, g.duur AS time, g.Kcal AS kcal, g.image AS img,
               c.naam AS category, l.naam AS country
        FROM gerechten g
        JOIN categorieen c ON g.categorie_id = c.id
        JOIN landen l ON g.country_id = l.id
        WHERE g.id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows === 0) {
    die('Gerecht niet gevonden.');
}

$recipe = $result->fetch_assoc();
$conn->close();
?>
<!DOCTYPE html>
<html lang="nl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo htmlspecialchars($recipe['title']); ?> - Recept</title>
  <style>
    :root {
      --accent: #d35400;
      --light-bg: #fafafa;
      --light-card: #fff;
      --dark-bg: #121212;
      --dark-card: #1e1e1e;
    }

    /* ====== BASIS ====== */
    body {
      font-family: Inter, sans-serif;
      background: var(--light-bg);
      color: #222;
      margin: 0;
      padding: 0;
      transition: background-color 0.3s, color 0.3s;
    }

    /* ====== DARK MODE ====== */
    .dark body {
      background-color: var(--dark-bg);
      color: #eee;
    }

    /* ====== DARK MODE KNOP ====== */
    #darkModeToggle {
      position: fixed;
      top: 16px;
      left: 16px;
      z-index: 999;
      display: flex;
      align-items: center;
      gap: 8px;
      padding: 10px 16px;
      border-radius: 12px;
      background-color: var(--accent);
      color: #fff;
      font-weight: 600;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
      cursor: pointer;
      transition: background-color 0.3s, transform 0.2s;
      border: none;
    }

    #darkModeToggle:hover {
      background-color: #e67e22;
      transform: translateY(-2px);
    }

    /* ====== CONTAINER ====== */
    .detail-container {
      background-color: var(--light-card);
      color: #222;
      padding: 32px;
      border-radius: 16px;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
      max-width: 900px;
      margin: 60px auto;
      transition: all 0.3s ease;
    }

    .dark .detail-container {
      background-color: var(--dark-card);
      color: #f2f2f2;
      box-shadow: 0 2px 10px rgba(255, 255, 255, 0.05);
      border: 1px solid #2a2a2a;
    }

    img {
      width: 100%;
      border-radius: 12px;
      max-height: 400px;
      object-fit: cover;
    }

    h1 {
      color: var(--accent);
      margin: 20px 0;
    }

    .pill {
      display: inline-block;
      background: #f2f2f2;
      padding: 6px 10px;
      border-radius: 8px;
      margin-right: 6px;
      font-size: 13px;
    }

    .dark .pill {
      background: #333;
      color: #f2f2f2;
    }

    .meta { margin-bottom: 16px; }
    .description { color: #666; line-height: 1.6; white-space: pre-wrap; }
    .dark .description { color: #ccc; }

    a.back {
      display: inline-block;
      margin-top: 20px;
      color: var(--accent);
      text-decoration: none;
    }

    a.back:hover { text-decoration: underline; }

    /* ====== FOOTER ====== */
    footer.site-footer {
      background-color: #fff;
      color: #666;
      border-top: 1px solid #ddd;
      padding: 40px 16px;
      transition: background-color 0.3s, color 0.3s;
    }

    .dark footer.site-footer {
      background-color: #1b1b1b;
      color: #ccc;
      border-top-color: #333;
    }

    footer.site-footer a {
      color: var(--accent);
      text-decoration: none;
    }

    .dark footer.site-footer a {
      color: #f39c12;
    }

    footer.site-footer .footer-container {
      max-width: 1100px;
      margin: 0 auto;
      display: flex;
      flex-wrap: wrap;
      justify-content: space-between;
      gap: 40px;
    }

    footer.site-footer .footer-section {
      flex: 1;
      min-width: 240px;
      display: flex;
      flex-direction: column;
    }

    footer.site-footer .social-icons {
      display: flex;
      gap: 16px;
      align-items: center;
      margin-top: 8px;
    }
  </style>
</head>
<body>

  <button id="darkModeToggle">🌙</button>

  <?php include 'includes/header.php'; ?>

  <div class="detail-container">
    <img src="<?php echo htmlspecialchars($recipe['img']); ?>" alt="<?php echo htmlspecialchars($recipe['title']); ?>">
    <h1><?php echo htmlspecialchars($recipe['title']); ?></h1>
    <div class="meta">
      <span class="pill"><?php echo htmlspecialchars($recipe['time']); ?> minuten</span>
      <span class="pill"><?php echo htmlspecialchars($recipe['kcal']); ?> kcal</span>
      <span class="pill"><?php echo htmlspecialchars($recipe['category']); ?></span>
      <span class="pill"><?php echo htmlspecialchars($recipe['country']); ?></span>
    </div>
    <div class="description">
      <?php echo nl2br(htmlspecialchars($recipe['description'])); ?>
    </div>
    <a href="index.php" class="back">← Terug naar overzicht</a>
  </div>

  <?php include 'includes/footer.php'; ?>

  <script>
    document.addEventListener("DOMContentLoaded", function () {
      const darkModeToggle = document.getElementById("darkModeToggle");
      const isDarkMode = localStorage.getItem("darkMode") === "true";

      // Start in juiste mode
      if (isDarkMode) {
        document.documentElement.classList.add("dark");
      }

      darkModeToggle.addEventListener("click", () => {
        document.documentElement.classList.toggle("dark");
        const darkEnabled = document.documentElement.classList.contains("dark");
        localStorage.setItem("darkMode", darkEnabled);
      });
    });
  </script>

</body>
</html>
