
<!DOCTYPE html>
<html lang="nl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Koolhydraatarme Recepten - Prototype</title>
<style>
:root {
  --accent: #e67e22;
  --text-dark: #222;
  --bg-light: #fafafa;
  --radius: 12px;
}
* { box-sizing: border-box; }
body { margin: 0; font-family: 'Inter', sans-serif; background: var(--bg-light); color: var(--text-dark); }
a { text-decoration: none; color: inherit; }


<?php

?>
<header>
  <style>
    header {
      background: #000;
      color: white;
      box-shadow: 0 2px 8px rgba(0,0,0,0.3);
      position: sticky;
      top: 0;
      z-index: 100;
    }
    .navbar {
      max-width: 1200px;
      margin: 0 auto;
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 14px 20px;
    }
    .nav-left { display: flex; align-items: center; gap: 10px; }
    .logo {
      font-weight: 800;
      font-size: 22px;
      color: #fff;
      display: flex;
      align-items: center;
      gap: 10px;
    }
    .logo img {
      height: 100px;
      width: 100px;
      border-radius: 6px;
      object-fit: cover;
      background: #111; /* subtiel verschil met zwart voor diepte */
      border: 2px solid #e67e22;
    }
    .nav-right { display: flex; align-items: center; gap: 12px; }
    .nav-right .btn {
      padding: 8px 16px;
      border-radius: 8px;
      border: 1px solid #e67e22;
      background: transparent;
      color: #e67e22;
      cursor: pointer;
      transition: all 0.2s ease;
    }
    .nav-right .btn:hover {
      background: #e67e22;
      color: white;
    }
  </style>



<header>
  <div class="navbar">
    <div class="nav-left">
      <div class="logo">
        <img src="img/Kookgemak.png" alt="Logo">
    KookGemak
      </div>
    </div>
    <div class="nav-right">
      <button class="btn" onclick="window.location='login.php'">Inloggen</button>
      <button class="btn" onclick="window.location='register.php'">Registreren</button>
    </div>
  </div>
    
</header>   
</body>
</html>
