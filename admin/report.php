<?php
require("../includes/auth_check.php");
if ($_SESSION['ruolo'] != 'admin') { header("Location: ../login.php"); exit(); }
require("../config/database.php");

$tot_clienti    = $conn->query("SELECT COUNT(*) AS t FROM utenti WHERE ruolo='cliente'")->fetch_assoc()['t'];
$tot_pren       = $conn->query("SELECT COUNT(*) AS t FROM prenotazioni")->fetch_assoc()['t'];
$pren_complete  = $conn->query("SELECT COUNT(*) AS t FROM prenotazioni WHERE stato='completata'")->fetch_assoc()['t'];
$pren_annullate = $conn->query("SELECT COUNT(*) AS t FROM prenotazioni WHERE stato='annullata'")->fetch_assoc()['t'];
$pren_corso     = $conn->query("SELECT COUNT(*) AS t FROM prenotazioni WHERE stato='in corso'")->fetch_assoc()['t'];
$pren_attesa    = $conn->query("SELECT COUNT(*) AS t FROM prenotazioni WHERE stato='in attesa'")->fetch_assoc()['t'];
$incasso_tot    = $conn->query("SELECT COALESCE(SUM(importo),0) AS t FROM fatture")->fetch_assoc()['t'];
$incasso_pag    = $conn->query("SELECT COALESCE(SUM(importo),0) AS t FROM fatture WHERE stato_pagamento='pagata'")->fetch_assoc()['t'];
$incasso_pend   = $conn->query("SELECT COALESCE(SUM(importo),0) AS t FROM fatture WHERE stato_pagamento='non pagata'")->fetch_assoc()['t'];

// Servizio più prenotato
$top_serv = $conn->query("SELECT s.nome_servizio, COUNT(*) AS cnt
    FROM prenotazioni p JOIN servizi s ON p.id_servizio=s.id
    GROUP BY p.id_servizio ORDER BY cnt DESC LIMIT 1")->fetch_assoc();

// Cliente più attivo
$top_cliente = $conn->query("SELECT u.nome, u.cognome, COUNT(*) AS cnt
    FROM prenotazioni p JOIN utenti u ON p.id_cliente=u.id
    GROUP BY p.id_cliente ORDER BY cnt DESC LIMIT 1")->fetch_assoc();

require("../includes/header.php");
?>

<div class="page-header">
  <div class="page-header-inner">
    <h2>📈 Report del sistema</h2>
    <p>Riepilogo statistico completo di SilverCare</p>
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
      <a href="/admin/messaggi.php" class="sidebar-link"><span class="sidebar-icon">✉️</span> Messaggi</a>
      <a href="/admin/report.php" class="sidebar-link active"><span class="sidebar-icon">📈</span> Report</a>
      <div style="border-top:1px solid var(--border); margin:12px 0;"></div>
      <a href="/clienti/logout.php" class="sidebar-link" style="color:#c62828;"><span class="sidebar-icon">🚪</span> Logout</a>
    </div>

    <div>
      <!-- KPI GRID -->
      <div class="dashboard-grid" style="margin-bottom:24px;">
        <div class="dash-stat">
          <div class="dash-stat-icon icon-blue">👥</div>
          <div><span class="dash-stat-num"><?= $tot_clienti ?></span><span class="dash-stat-label">Clienti totali</span></div>
        </div>
        <div class="dash-stat">
          <div class="dash-stat-icon icon-green">📅</div>
          <div><span class="dash-stat-num"><?= $tot_pren ?></span><span class="dash-stat-label">Prenotazioni totali</span></div>
        </div>
        <div class="dash-stat">
          <div class="dash-stat-icon icon-amber">💶</div>
          <div><span class="dash-stat-num">€<?= number_format($incasso_pag,2,',','.') ?></span><span class="dash-stat-label">Incassato</span></div>
        </div>
        <div class="dash-stat">
          <div class="dash-stat-icon icon-purple">⏳</div>
          <div><span class="dash-stat-num">€<?= number_format($incasso_pend,2,',','.') ?></span><span class="dash-stat-label">In attesa</span></div>
        </div>
      </div>

      <div style="display:grid; grid-template-columns:1fr 1fr; gap:20px; margin-bottom:24px;">
        <!-- STATO PRENOTAZIONI -->
        <div class="card">
          <h3 style="margin-bottom:16px;">📋 Stato prenotazioni</h3>
          <div style="display:flex; flex-direction:column; gap:10px;">
            <?php
            $stati = [
              ['Completate', $pren_complete, 'badge-green'],
              ['In corso',   $pren_corso,    'badge-blue'],
              ['In attesa',  $pren_attesa,   'badge-orange'],
              ['Annullate',  $pren_annullate,'badge-red'],
            ];
            foreach ($stati as $s): ?>
            <div style="display:flex; justify-content:space-between; align-items:center; padding:8px 0; border-bottom:1px solid var(--border);">
              <span style="color:var(--text-light);"><?= $s[0] ?></span>
              <span class="badge <?= $s[2] ?>"><?= $s[1] ?></span>
            </div>
            <?php endforeach; ?>
          </div>
        </div>

        <!-- HIGHLIGHT -->
        <div class="card">
          <h3 style="margin-bottom:16px;">🏆 Record</h3>
          <?php if ($top_serv): ?>
          <div style="margin-bottom:18px; padding:14px; background:var(--cream); border-radius:var(--radius-sm);">
            <div style="font-size:12px; text-transform:uppercase; letter-spacing:1px; color:var(--text-light); margin-bottom:4px;">Servizio più richiesto</div>
            <div style="font-weight:700; color:var(--slate); font-size:17px;"><?= htmlspecialchars($top_serv['nome_servizio']) ?></div>
            <div style="font-size:14px; color:var(--text-light);"><?= $top_serv['cnt'] ?> prenotazioni</div>
          </div>
          <?php endif; ?>
          <?php if ($top_cliente): ?>
          <div style="padding:14px; background:var(--cream); border-radius:var(--radius-sm);">
            <div style="font-size:12px; text-transform:uppercase; letter-spacing:1px; color:var(--text-light); margin-bottom:4px;">Cliente più attivo</div>
            <div style="font-weight:700; color:var(--slate); font-size:17px;"><?= htmlspecialchars($top_cliente['nome'].' '.$top_cliente['cognome']) ?></div>
            <div style="font-size:14px; color:var(--text-light);"><?= $top_cliente['cnt'] ?> prenotazioni</div>
          </div>
          <?php endif; ?>
        </div>
      </div>

      <!-- RIEPILOGO FINANZIARIO -->
      <div class="card">
        <h3 style="margin-bottom:16px;">💰 Riepilogo finanziario</h3>
        <div style="display:grid; grid-template-columns:repeat(3,1fr); gap:16px; text-align:center;">
          <div style="padding:20px; background:var(--cream); border-radius:var(--radius-sm);">
            <div style="font-family:'Playfair Display',serif; font-size:24px; font-weight:700; color:var(--slate);">€<?= number_format($incasso_tot,2,',','.') ?></div>
            <div style="font-size:13px; color:var(--text-light); margin-top:4px;">Fatturato totale</div>
          </div>
          <div style="padding:20px; background:#e6f4ea; border-radius:var(--radius-sm);">
            <div style="font-family:'Playfair Display',serif; font-size:24px; font-weight:700; color:#2e7d32;">€<?= number_format($incasso_pag,2,',','.') ?></div>
            <div style="font-size:13px; color:#2e7d32; margin-top:4px;">Pagato ✅</div>
          </div>
          <div style="padding:20px; background:#fff3e0; border-radius:var(--radius-sm);">
            <div style="font-family:'Playfair Display',serif; font-size:24px; font-weight:700; color:#e65100;">€<?= number_format($incasso_pend,2,',','.') ?></div>
            <div style="font-size:13px; color:#e65100; margin-top:4px;">In sospeso ⏳</div>
          </div>
        </div>
      </div>
    </div>

  </div>
</main>

<?php require("../includes/footer.php"); ?>
