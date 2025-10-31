<?php
include 'db_connect.php';

// Haal gerechten op uit de database met JOIN voor categorie en land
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
            'people' => 4 // Standaard aantal personen, kan aangepast worden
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
    <title>Kookgemak</title>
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

/* Dark Mode */
.dark {
  --bg: #121212;
  --card-bg: #1e1e1e;
  --text: #ffffff;
  --muted: #aaa;
  --accent: #d35400; 
}

body {
  font-family: Inter, system-ui, -apple-system, 'Segoe UI', Roboto, 'Helvetica Neue', Arial;
  margin: 0;
  background-color: var(--bg); 
  color: var(--text);          
  transition: background-color 0.3s, color 0.3s;
}


/* Dark Mode styling */
.dark body {
  background-color: #121212;  
  color: #ffffff;
}

/* Light Mode */
footer {
  background-color: #f5f5f5;
  color: #666;
  padding: 30px 16px;
  text-align: center;
  transition: background-color 0.3s, color 0.3s;
}

/* Dark Mode */
.dark footer {
  background-color: #1e1e1e;
  color: #ac9b9bff;
}



header, .card, .recipe {
  background: var(--card-bg);
  color: var(--text);
  transition: background 0.3s, color 0.3s;
}


.pill {
  display: inline-block;
  padding: 6px 8px;
  border-radius: 8px;
  font-size: 12px;
  margin-right: 6px;

 
  background: white;
  color: black;
  border: 1px solid #ccc;
  transition: background 0.3s, color 0.3s;
}

/* Dark Mode pillen */
.dark .pill {
  background: black;
  color: white;
  border: 1px solid #444;
}


.actions .btn {
  transition: background 0.3s, color 0.3s, border 0.3s;
}


.btn.ghost {
  background: white;
  color: black;
  border: 1px solid #ccc;
}

/* knop in Dark Mode */
.dark .btn.ghost {
  background: black;
  color: white;
  border: 1px solid #444;
}

#darkModeToggle {
  position: fixed;
  top: 16px;
  left: 16px;
  z-index: 50;
  display: flex;
  align-items: center;
  gap: 8px;
  padding: 10px 16px;
  border-radius: 12px;          
  background-color: var(--accent); 
  color: white;                  
  font-weight: 600;
  box-shadow: 0 4px 12px rgba(0,0,0,0.3);
  cursor: pointer;
  transition: background-color 0.3s, transform 0.2s;
}

#darkModeToggle:hover {
  background-color: #e67e22; 
  transform: translateY(-2px);
}



a {
  color: var(--accent);
  transition: color 0.3s;
}

        .topbar { 
         max-width: var(--container);
         margin: 0 auto;
         display: flex;
         align-items: center;
         gap: 16px;
         padding: 18px; 
        }

        .logo {
             font-weight: 700;
              font-size: 20px;
               color: var(--accent);
             }


        .searchbox { flex: 1; }

        .searchbox input {
         width: 100%;
         padding: 10px 14px;
         border-radius: 999px;
         border: 1px solid #e6e6e6;
        }
        
        .container {
         max-width: var(--container);
         margin: 24px auto; display: grid;
         grid-template-columns: 260px 1fr;
         gap: 24px;
         padding: 0 16px;
         }

        .card {
         background: var(--card-bg);
         padding: 18px;
         border-radius: var(--radius);
         box-shadow: 0 6px 18px rgba(0, 0, 0, 0.03);
            }

        .filters h3 { margin: 0 0 12px; }

        .filters label { display: flex;
         gap: 8px;
         align-items: center;
         margin-bottom: 8px;
         cursor: pointer;
         }

        .grid {
         display: grid;
         grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
         gap: 18px;
         }

        .recipe { 
         background: var(--card-bg);
         border-radius: 12px;
         overflow: hidden;
         box-shadow: 0 6px 18px rgba(0, 0, 0, 0.04);
         display: flex;
         flex-direction: column;
         }

        .recipe img {
         width: 100%;
         height: 160px;
         object-fit: cover;
         }

        .meta {
         padding: 12px 14px;
         flex: 1;
         display: flex;
         flex-direction: column;
         }

        .meta h4 {
         margin: 0 0 6px;
         font-size: 16px;
        }

        .meta p {
         margin: 0 0 10px;
         color: var(--muted);
         font-size: 13px;
        }

        .pill {
         display: inline-block;
         padding: 6px 8px;
         border-radius: 8px;
         background: #f2f2f2;
         font-size: 12px;
         margin-right: 6px;
         }

        .actions {
         margin-top: auto;
         display: flex;
         gap: 8px;
         }

        .btn {
         padding: 8px 12px;
         border-radius: 8px;
         border: 0;
         cursor: pointer;
         }

        .btn.primary {
         background: var(--accent);
         color: white;
         }

        .btn.ghost {
         background: transparent;
         border: 1px solid #ddd;
         }

        .toolbar {
         display: flex;
         justify-content: space-between;
         align-items: center;
         margin-bottom: 12px;
         }

        footer { 
         max-width: var(--container);
         margin: 30px auto;
         padding: 30px 16px;
         color: #666;
         }

        @media (max-width:900px) { .container { grid-template-columns: 1fr; } .filters { order: 2; } }
    </style>
</head>


<body>
<header>

  <!-- Dark Mode Switch -->
  <div class="fixed top-4 left-4 z-50">
    <button id="darkModeToggle" 
            class="flex items-center gap-2 bg-gray-800 text-white px-4 py-2 rounded-full shadow-lg hover:bg-gray-700 transition-colors duration-300 focus:outline-none">
      <span id="toggleIcon">🌙</span>
      <span id="toggleText">Dark Mode</span>
    </button>
  </div>

  <?php include 'includes/header.php'; ?>

    <div class="topbar">
        <div class="logo">Recepten</div>
        <div class="searchbox">
            <input id="searchInput" type="search" placeholder="Zoek recepten... (bijv. zalm, salade)">
        </div>
        <div>
            <button id="openFilters" class="btn ghost">Filters</button>
        </div>
    </div>

</header>

<main class="container">

    
    <aside class="filters card" id="filtersPanel">
        <h3>Filters</h3>

        <!-- Soort gerecht -->
        <div style="margin-top:12px">
            <strong>Soort gerecht</strong>
            <div>
                <label><input type="radio" name="category" value="" checked> Alle</label>
                <label><input type="radio" name="category" value="Hoofdgerecht"> Hoofdgerecht</label>
                <label><input type="radio" name="category" value="Lunch"> Lunch</label>
                <label><input type="radio" name="category" value="Ontbijt"> Ontbijt</label>
                <label><input type="radio" name="category" value="Bijgerecht"> Bijgerecht</label>
            </div>
        </div>

        <!-- Landelijk gerecht -->
        <div style="margin-top:12px">
            <strong>Landelijk gerecht</strong>
            <div>
                <label><input type="radio" name="country" value="" checked> Alle</label>
                <label><input type="radio" name="country" value="Nederlands"> Nederlands</label>
                <label><input type="radio" name="country" value="Grieks"> Grieks</label>
                <label><input type="radio" name="country" value="Indiaas"> Indiaas</label>
                <label><input type="radio" name="country" value="Duits"> Duits</label>
            </div>
        </div>

        <div style="margin-top:14px; display:flex; gap:8px;">
            <button id="applyFilters" class="btn primary">Toepassen</button>
            <button id="clearFilters" class="btn ghost">Reset</button>
        </div>
    </aside>

   
    <section>
        <div class="toolbar">
            <div><strong id="resultsCount">0 recepten</strong></div>
            <div>
                <label>Sorteren:
                    <select id="sortSelect">
                        <option value="relevance">Relevantie</option>
                        <option value="time">Kooktijd</option>
                        <option value="kcal">Kcal</option>
                    </select>
                </label>
            </div>
        </div>

        <div id="recipesGrid" class="grid"></div>

        <div style="margin-top:18px; text-align:center">
            <button id="loadMore" class="btn primary">Laad meer</button>
        </div>
    </section>

</main>




<script>
    let page = 1;
    let pages = 1;
    const perPage = 8;
    const grid = document.getElementById('recipesGrid');
    const resultsCount = document.getElementById('resultsCount');
    const loadMoreBtn = document.getElementById('loadMore');

    function getFilterParams() {
        const search   = document.getElementById('searchInput').value.trim();
        const category = document.querySelector('input[name="category"]:checked')?.value || '';
        const country  = document.querySelector('input[name="country"]:checked')?.value || '';
        const phase    = document.querySelector('input[name="phase"]:checked')?.value || '';
        const sort     = document.getElementById('sortSelect').value;
        return { search, category, country, phase, sort };
    }

    function loadRecipes(reset = false) {
        if (reset) {
            page = 1;
            grid.innerHTML = '';
        }

        const params = getFilterParams();

        let filtered = window.recipes.filter(r => {
            if (params.search && !r.title.toLowerCase().includes(params.search.toLowerCase())) return false;
            if (params.category && r.category !== params.category) return false;
            if (params.country && r.country !== params.country) return false;
            if (params.phase && r.phase !== params.phase) return false;
            return true;
        });

        if (params.sort === 'time') filtered.sort((a,b) => parseInt(a.time) - parseInt(b.time));
        if (params.sort === 'kcal') filtered.sort((a,b) => a.kcal - b.kcal);

        const total = filtered.length;
        pages = Math.ceil(total / perPage);
        const offset = (page - 1) * perPage;
        const paged = filtered.slice(offset, offset + perPage);

        resultsCount.textContent = total + (total === 1 ? ' recept' : ' recepten');
        paged.forEach(renderRecipeCard);
        loadMoreBtn.style.display = page >= pages ? 'none' : 'inline-block';
    }
    function viewRecipe(id) {
    window.location.href = 'detail.php?id=' + id;
}
function renderRecipeCard(r) {
    const el = document.createElement('article');
    el.className = 'recipe card';
    el.innerHTML = `
        <img src="${r.img}" alt="${escapeHtml(r.title)}">
        <div class="meta">
            <h4>${escapeHtml(r.title)}</h4>
         <p>
    <span class="pill">${r.time} min</span>
    <span class="pill">${r.people} pers.</span>
    <span class="pill">${r.kcal} kcal</span>
</p>

            <div class="actions">
                <button class="btn ghost" onclick="viewRecipe(${r.id})">Bekijk</button>
                <button class="btn primary" onclick="saveFavourite(${r.id})">Favoriet</button>
            </div>
        </div>
    `



    ;
    grid.appendChild(el);
}



    
    function escapeHtml(text) {
        return text.replace(/&/g, '&amp;')
                   .replace(/</g, '&lt;')
                   .replace(/>/g, '&gt;')
                   .replace(/"/g, '&quot;');
    }

  
    function saveFavourite(id) { alert('Toegevoegd aan favorieten: ' + id); }

    document.getElementById('applyFilters').addEventListener('click', () => loadRecipes(true));
    document.getElementById('clearFilters').addEventListener('click', () => {
        document.getElementById('searchInput').value = '';
        document.querySelector('input[name="category"][value=""]').checked = true;
        document.querySelector('input[name="country"][value=""]').checked = true;
        loadRecipes(true);
    });
    document.getElementById('searchInput').addEventListener('keyup', e => {
        if (e.key === 'Enter') loadRecipes(true);
    });
    document.getElementById('sortSelect').addEventListener('change', () => loadRecipes(true));
    document.getElementById('loadMore').addEventListener('click', () => { page++; loadRecipes(); });
    document.getElementById('openFilters').addEventListener('click', () => {
        const panel = document.getElementById('filtersPanel');
        panel.style.display = panel.style.display === 'none' ? 'block' : 'none';
    });

    loadRecipes(true);


  const toggle = document.getElementById('darkModeToggle');
  const icon = document.getElementById('toggleIcon');
  const text = document.getElementById('toggleText');


  if (localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
    document.documentElement.classList.add('dark');
    icon.textContent = '☀️';
    text.textContent = 'Light Mode';
  }

  toggle.addEventListener('click', () => {
    document.documentElement.classList.toggle('dark');
    if (document.documentElement.classList.contains('dark')) {
      localStorage.theme = 'dark';
      icon.textContent = '☀️';
      text.textContent = 'Light Mode';
    } else {
      localStorage.theme = 'light';
      icon.textContent = '🌙';
      text.textContent = 'Dark Mode';
    }
  });
</script>



<!-- <footer>
  &copy; 2025 Kookgemak. Alle rechten voorbehouden.
</footer> -->


<?php include 'includes/footer.php'; ?>

</body>
</html>
