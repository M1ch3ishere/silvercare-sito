<?php
require("../includes/auth_check.php");
if ($_SESSION['ruolo'] != 'admin') { header("Location: ../login.php"); exit(); }
require("../config/database.php");

$tot_clienti    = $conn->query("SELECT COUNT(*) AS t FROM utenti WHERE ruolo='cliente'")->fetch_assoc()['t'];
$tot_pren       = $conn->query("SELECT COUNT(*) AS t FROM prenotazioni")->fetch_assoc()['t'];
$incasso_totale = $conn->query("SELECT COALESCE(SUM(importo),0) AS t FROM fatture")->fetch_assoc()['t'];
$incasso_pagato = $conn->query("SELECT COALESCE(SUM(importo),0) AS t FROM fatture WHERE stato_pagamento='pagata'")->fetch_assoc()['t'];
$msg_non_letti  = $conn->query("SELECT COUNT(*) AS t FROM messaggi_clienti")->fetch_assoc()['t'];

// Ultime prenotazioni
$ultime = $conn->query("SELECT p.id, u.nome, u.cognome, s.nome_servizio, p.data_servizio, p.stato
    FROM prenotazioni p
    JOIN utenti u ON p.id_cliente=u.id
    JOIN servizi s ON p.id_servizio=s.id
    ORDER BY p.data_servizio DESC LIMIT 5");

require("../includes/header.php");
?>

<div class="page-header">
  <div class="page-header-inner">
    <h2>🛡️ Dashboard Amministratore</h2>
    <p>Pannello di controllo SilverCare</p>
  </div>
</div>

<main>
  <div style="display:grid; grid-template-columns:230px 1fr; gap:28px; align-items:start;">

    <!-- SIDEBAR -->
    <div class="admin-sidebar">
      <div class="sidebar-title">Menu Admin</div>
      <a href="/admin/dashboard.php" class="sidebar-link active">
        <span class="sidebar-icon">📊</span> Dashboard
      </a>
      <a href="/admin/clienti.php" class="sidebar-link">
        <span class="sidebar-icon">👥</span> Clienti
      </a>
      <a href="/admin/fatture.php" class="sidebar-link">
        <span class="sidebar-icon">🧾</span> Fatture
      </a>
      <a href="/admin/prenotazioni.php" class="sidebar-link">
        <span class="sidebar-icon">📅</span> Prenotazioni
      </a>
      <a href="/admin/messaggi.php" class="sidebar-link">
        <span class="sidebar-icon">✉️</span> Messaggi
      </a>
      <a href="/admin/report.php" class="sidebar-link">
        <span class="sidebar-icon">📈</span> Report
      </a>
      <div style="border-top:1px solid var(--border); margin:12px 0;"></div>
      <a href="/clienti/logout.php" class="sidebar-link" style="color:#c62828;">
        <span class="sidebar-icon">🚪</span> Logout
      </a>
    </div>

    <!-- CONTENUTO -->
    <div>
      <!-- STATS -->
      <div class="dashboard-grid">
        <div class="dash-stat">
          <div class="dash-stat-icon icon-blue">👥</div>
          <div class="dash-stat-info">
            <span class="dash-stat-num"><?= $tot_clienti ?></span>
            <span class="dash-stat-label">Clienti registrati</span>
          </div>
        </div>
        <div class="dash-stat">
          <div class="dash-stat-icon icon-green">📅</div>
          <div class="dash-stat-info">
            <span class="dash-stat-num"><?= $tot_pren ?></span>
            <span class="dash-stat-label">Prenotazioni totali</span>
          </div>
        </div>
        <div class="dash-stat">
          <div class="dash-stat-icon icon-amber">💶</div>
          <div class="dash-stat-info">
            <span class="dash-stat-num">€<?= number_format($incasso_pagato,2,',','.') ?></span>
            <span class="dash-stat-label">Incassato</span>
          </div>
        </div>
        <div class="dash-stat">
          <div class="dash-stat-icon icon-purple">✉️</div>
          <div class="dash-stat-info">
            <span class="dash-stat-num"><?= $msg_non_letti ?></span>
            <span class="dash-stat-label">Messaggi ricevuti</span>
          </div>
        </div>
      </div>

      <!-- ULTIME PRENOTAZIONI -->
      <div class="card">
        <h3 style="margin-bottom:16px;">🕐 Ultime prenotazioni</h3>
        <div class="table-wrap">
          <table>
            <thead>
              <tr><th>#</th><th>Cliente</th><th>Servizio</th><th>Data</th><th>Stato</th></tr>
            </thead>
            <tbody>
              <?php if ($ultime->num_rows > 0):
                while ($r = $ultime->fetch_assoc()):
                  $badge = match($r['stato']) {
                    'completata' => 'badge-green', 'in corso' => 'badge-blue',
                    'in attesa' => 'badge-orange', 'annullata' => 'badge-red', default => 'badge-gray'
                  };
              ?>
              <tr>
                <td><?= $r['id'] ?></td>
                <td><?= htmlspecialchars($r['nome'].' '.$r['cognome']) ?></td>
                <td><?= htmlspecialchars($r['nome_servizio']) ?></td>
                <td><?= date('d/m/Y', strtotime($r['data_servizio'])) ?></td>
                <td><span class="badge <?= $badge ?>"><?= htmlspecialchars($r['stato']) ?></span></td>
              </tr>
              <?php endwhile; else: ?>
              <tr><td colspan="5" style="text-align:center; padding:24px; color:var(--text-light);">Nessuna prenotazione.</td></tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
        <div style="margin-top:14px;">
          <a href="/admin/prenotazioni.php" style="color:var(--amber); font-weight:600; font-size:14px;">Vedi tutte le prenotazioni →</a>
        </div>
      </div>
    </div>
  </div>
</main>

<?php require("../includes/footer.php"); ?>
