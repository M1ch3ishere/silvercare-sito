<?php
require("../includes/auth_check.php");
if ($_SESSION['ruolo'] != 'admin') { header("Location: ../login.php"); exit(); }
require("../config/database.php");

$result = $conn->query("SELECT m.id, u.nome, u.cognome, u.email, m.oggetto, m.messaggio, m.data_invio
    FROM messaggi_clienti m
    JOIN utenti u ON m.id_cliente=u.id
    ORDER BY m.data_invio DESC");

require("../includes/header.php");
?>

<div class="page-header">
  <div class="page-header-inner">
    <h2>✉️ Messaggi dei clienti</h2>
    <p>Leggi e gestisci i messaggi ricevuti</p>
  </div>
</div>

<main>
  <div style="display:grid; grid-template-columns:230px 1fr; gap:28px; align-items:start;">

    <div class="admin-sidebar">
      <div class="sidebar-title">Menu Admin</div>
      <a href="/admin/dashboard.php" class="sidebar-link"><span class="sidebar-icon">📊</span> Dashboard</a>
      <a href="/admin/clienti.php" class="sidebar-link"><span class="sidebar-icon">👥</span> Clienti</a>
      <a href="/admin/fatture.php" class="sidebar-link"><span class="sidebar-icon">🧾</span> Fatture</a>
      <a href="/admin/prenotazioni.php" class="sidebar-link"><span class="sidebar-icon">📅</span> Prenotazioni</a>
      <a href="/admin/messaggi.php" class="sidebar-link active"><span class="sidebar-icon">✉️</span> Messaggi</a>
      <a href="/admin/report.php" class="sidebar-link"><span class="sidebar-icon">📈</span> Report</a>
      <div style="border-top:1px solid var(--border); margin:12px 0;"></div>
      <a href="/clienti/logout.php" class="sidebar-link" style="color:#c62828;"><span class="sidebar-icon">🚪</span> Logout</a>
    </div>

    <div>
      <?php if ($result->num_rows > 0):
        while ($r = $result->fetch_assoc()): ?>
      <div class="card" style="margin-bottom:16px;">
        <div style="display:flex; justify-content:space-between; align-items:flex-start; flex-wrap:wrap; gap:8px; margin-bottom:12px;">
          <div>
            <strong style="font-size:16px;"><?= htmlspecialchars($r['nome'].' '.$r['cognome']) ?></strong>
            <span style="color:var(--text-light); font-size:14px; margin-left:8px;"><?= htmlspecialchars($r['email']) ?></span>
          </div>
          <span style="font-size:13px; color:var(--text-light);"><?= date('d/m/Y H:i', strtotime($r['data_invio'])) ?></span>
        </div>
        <div style="font-weight:600; color:var(--slate); margin-bottom:8px;">📌 <?= htmlspecialchars($r['oggetto']) ?></div>
        <p style="color:var(--text-light); font-size:15px; line-height:1.6;"><?= nl2br(htmlspecialchars($r['messaggio'])) ?></p>
        <div style="margin-top:14px;">
          <a href="mailto:<?= htmlspecialchars($r['email']) ?>?subject=Re: <?= urlencode($r['oggetto']) ?>"
             class="btn-primary" style="display:inline-block; padding:8px 18px; font-size:14px;">↩️ Rispondi via email</a>
        </div>
      </div>
      <?php endwhile; else: ?>
      <div class="card" style="text-align:center; padding:48px; color:var(--text-light);">
        <div style="font-size:48px; margin-bottom:12px;">📭</div>
        <p>Nessun messaggio ricevuto.</p>
      </div>
      <?php endif; ?>
    </div>
  </div>
</main>

<?php require("../includes/footer.php"); ?>
