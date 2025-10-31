<?php
session_start();
if (!isset($_SESSION['username']) || strtolower($_SESSION['username']) !== 'admin') {
    header("Location: index.php");
    exit();
}

include 'db_connect.php';

// Haal gerechten op met categorie en land
$sql = "SELECT g.id, g.titel AS title, g.beschrijving AS description, g.duur AS time, g.Kcal AS kcal, g.image AS img,
               c.naam AS category, l.naam AS country
        FROM gerechten g
        JOIN categorieen c ON g.categorie_id = c.id
        JOIN landen l ON g.country_id = l.id";
$result = $conn->query($sql);

$recipes = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $recipes[] = [
            'id' => $row['id'],
            'title' => $row['title'],
            'description' => $row['description'],
            'time' => $row['time'],
            'kcal' => (int)$row['kcal'],
            'img' => $row['img'],
            'category' => $row['category'],
            'country' => $row['country'],
            'people' => 4
        ];
    }
}
$conn->close();
?>

<script>
window.recipes = <?php echo json_encode($recipes); ?>;
</script>

<!doctype html>
<html lang="nl">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin - Kookgemak</title>
  <style>
  :root {
    --accent: #d35400;
    --muted: #6b6b6b;
    --bg: #fafafa;
    --card-bg: #fff;
    --radius: 12px;
    --container: 1100px;
    --text: #222;
  }
  .dark { --bg:#121212; --card-bg:#1e1e1e; --text:#fff; --muted:#aaa; }
  body {
  font-family: Inter, system-ui, ...;
  margin: 0;
  background-color: var(--bg);
  color: var(--text);
  transition: background-color 0.3s, color 0.3s;
}

/* Dark Mode */
.dark body {
  background-color: #121212;  
  color: #ffffff;
}

  header, .card, .recipe {
    background: var(--card-bg);
    color: var(--text);
    transition: background 0.3s, color 0.3s;
  }
  .topbar {
    max-width: var(--container);
    margin: 0 auto;
    display: flex;
    align-items: center;
    gap: 16px;
    padding: 18px;
  }
  .logo { font-weight:700; font-size:20px; color:var(--accent); }
  .searchbox { flex:1; }
  .searchbox input {
    width:100%; padding:10px 14px; border-radius:999px; border:1px solid #e6e6e6;
  }
  .container {
    max-width:var(--container);
    margin:24px auto;
    display:grid;
    grid-template-columns:260px 1fr;
    gap:24px;
    padding:0 16px;
  }
  .card {
    background:var(--card-bg);
    padding:18px;
    border-radius:var(--radius);
    box-shadow:0 6px 18px rgba(0,0,0,0.03);
  }
  .grid {
    display:grid;
    grid-template-columns:repeat(auto-fill,minmax(260px,1fr));
    gap:18px;
  }
  .recipe {
    background:var(--card-bg);
    border-radius:12px;
    overflow:hidden;
    box-shadow:0 6px 18px rgba(0,0,0,0.04);
    display:flex;
    flex-direction:column;
  }
  .recipe img {
    width:100%;
    height:160px;
    object-fit:cover;
  }
  .meta { padding:12px 14px; flex:1; display:flex; flex-direction:column; }
  .meta h4 { margin:0 0 6px; font-size:16px; }
  .pill { display:inline-block; padding:6px 8px; border-radius:8px; background:#f2f2f2; font-size:12px; margin-right:6px; }
  .dark .pill {
  background: black;
  color: white;
  border: 1px solid #444;
}
  .actions { margin-top:auto; display:flex; gap:8px; }
  .btn { padding:8px 12px; border-radius:8px; border:0; cursor:pointer; }
  .btn.primary { background:var(--accent); color:white; }
  .btn.ghost { background:transparent; border:1px solid #ddd; }
  #darkModeToggle {
    position:fixed; top:16px; left:16px; z-index:50;
    background-color:var(--accent); color:white; font-weight:600;
    padding:10px 16px; border-radius:12px; cursor:pointer;
    transition:background-color 0.3s, transform 0.2s;
  }

  .actions .btn {
    padding: 8px 12px;
    border-radius: 8px;
    border: 0;
    cursor: pointer;
    transition: background 0.3s, color 0.3s, border 0.3s;
}

/* Bewerk knop (ghost) */
.actions .btn.ghost {
    background: white;      /* altijd wit */
    color: black;           /* altijd zwart */
    border: 1px solid #ccc;
}

/* Hover-effect voor ghost-knop */
.actions .btn.ghost:hover {
    background: #f0f0f0;
}

/* Dark Mode: overschrijf niks, blijft wit met zwart */
.dark .actions .btn.ghost {
    background: white !important;
    color: black !important;
    border: 1px solid #ccc !important;
}

  #darkModeToggle:hover { background-color:#e67e22; transform:translateY(-2px); }

  /* Plusknop */
  .add-button {
    position:fixed;
    bottom:40px;
    right:40px;
    background-color:var(--accent);
    color:white;
    border:none;
    border-radius:50%;
    width:70px;
    height:70px;
    font-size:40px;
    font-weight:bold;
    cursor:pointer;
    box-shadow:0px 6px 15px rgba(0,0,0,0.3);
    transition:0.3s;
  }
  .add-button:hover { transform:scale(1.1); background-color:#e67e22; }
  </style>
</head>

<body>
<header>
  <button id="darkModeToggle">🌙 Dark Mode</button>
  <?php include 'includes/header.php'; ?>

  <div class="topbar">
    <div class="logo">Admin Recepten</div>
    <div class="searchbox"><input id="searchInput" type="search" placeholder="Zoek recept..."></div>
  </div>
</header>



  <section>
    <div id="recipesGrid" class="grid"></div>
  </section>
</main>

<!-- Grote plus knop -->
<a href="toevoegen.php"><button class="add-button">+</button></a>

<script>
const recipes = window.recipes;
const grid = document.getElementById('recipesGrid');
const searchInput = document.getElementById('searchInput');

function renderRecipes(list) {
  grid.innerHTML = '';
  list.forEach(r => {
    const el = document.createElement('article');
    el.className = 'recipe card';
    el.innerHTML = `
      <img src="${r.img}" alt="${escapeHtml(r.title)}">
      <div class="meta">
        <h4>${escapeHtml(r.title)}</h4>
        <p><span class="pill">${r.time}</span> <span class="pill">${r.kcal} kcal</span></p>
        <div class="actions">
          <button class="btn ghost" onclick="editRecipe(${r.id})">Bewerk</button>
          <button class="btn primary" onclick="deleteRecipe(${r.id})">Verwijder</button>
        </div>
      </div>`;
    grid.appendChild(el);
  });
}

function editRecipe(id) {
  window.location.href = 'bewerk.php?id=' + id;
}
function deleteRecipe(id) {
  if (confirm('Weet je zeker dat je dit recept wilt verwijderen?')) {
    window.location.href = 'verwijder.php?id=' + id;
  }
}
function escapeHtml(text) {
  return text.replace(/&/g, '&amp;')
             .replace(/</g, '&lt;')
             .replace(/>/g, '&gt;')
             .replace(/"/g, '&quot;');
}

function filterRecipes() {
  const q = searchInput.value.toLowerCase();
  const filtered = recipes.filter(r => r.title.toLowerCase().includes(q));
  renderRecipes(filtered);
}

searchInput.addEventListener('keyup', filterRecipes);
renderRecipes(recipes);

// darkmode
const toggle = document.getElementById('darkModeToggle');
if (localStorage.theme === 'dark') document.documentElement.classList.add('dark');
toggle.addEventListener('click', () => {
  document.documentElement.classList.toggle('dark');
  localStorage.theme = document.documentElement.classList.contains('dark') ? 'dark' : 'light';
});
</script>
</body>
</html>