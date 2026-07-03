<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SilverCare — Assistenza per Anziani e Disabili</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>

<header>
  <div class="header-inner">
    <a href="/index.php" class="logo">
      <img src="/immagini/logo-icon.svg" class="logo-icon-img" alt="SilverCare logo">
      <span class="logo-text">Silver<span>Care</span></span>
    </a>
    <nav>
      <?php if (isset($_SESSION['user_id']) && isset($_SESSION['ruolo'])): ?>
        <?php if ($_SESSION['ruolo'] === 'admin'): ?>
          <a href="/admin/dashboard.php">🛡️ Area Admin</a>
        <?php else: ?>
          <a href="/clienti/dashboard.php">👤 La Mia Area</a>
          <a href="/clienti/prenotazioni.php">📅 Prenotazioni</a>
          <a href="/clienti/fatture.php">🧾 Fatture</a>
          <a href="/clienti/profilo.php">⚙️ Profilo</a>
        <?php endif; ?>
        <span class="nav-divider"></span>
        <a href="/clienti/logout.php" class="nav-cta">Logout</a>
      <?php else: ?>
        <a href="/index.php">Home</a>
        <a href="/servizi.php">Servizi</a>
        <a href="/chi-siamo.php">Chi siamo</a>
        <a href="/contatti.php">Contatti</a>
        <span class="nav-divider"></span>
        <a href="/login.php">Accedi</a>
        <a href="/registrazione.php" class="nav-cta">Registrati</a>
      <?php endif; ?>
    </nav>
  </div>
</header>
