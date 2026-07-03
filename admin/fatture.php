<?php
require("../includes/auth_check.php");
if ($_SESSION['ruolo'] != 'admin') { header("Location: ../login.php"); exit(); }
require("../config/database.php");

if (isset($_GET['paga'])) {
    $id = (int)$_GET['paga'];
    $conn->query("UPDATE fatture SET stato_pagamento='pagata' WHERE id=$id");
    header("Location: fatture.php?ok=1");
    exit();
}

$result = $conn->query("SELECT f.id, u.nome, u.cognome, s.nome_servizio, f.importo, f.data_fattura, f.stato_pagamento
    FROM fatture f
    JOIN utenti u ON f.id_cliente=u.id
    JOIN prenotazioni p ON f.id_prenotazione=p.id
    JOIN servizi s ON p.id_servizio=s.id
    ORDER BY f.data_fattura DESC");

$tot_fatturato = $conn->query("SELECT COALESCE(SUM(importo),0) AS t FROM fatture")->fetch_assoc()['t'];
$tot_pagato    = $conn->query("SELECT COALESCE(SUM(importo),0) AS t FROM fatture WHERE stato_pagamento='pagata'")->fetch_assoc()['t'];
$tot_pending   = $conn->query("SELECT COALESCE(SUM(importo),0) AS t FROM fatture WHERE stato_pagamento='non pagata'")->fetch_assoc()['t'];

require("../includes/header.php");
?>

<div class="page-header">
  <div class="page-header-inner">
    <h2>🧾 Gestione fatture</h2>
    <p>Monitora e aggiorna lo stato dei pagamenti</p>
  </div>
</div>

<main>
  <div style="display:grid; grid-template-columns:230px 1fr; gap:28px; align-items:start;">
    <div class="admin-sidebar">
      <div class="sidebar-title">Menu Admin</div>
      <a href="/admin/dashboard.php" class="sidebar-link"><span class="sidebar-icon">📊</span> Dashboard</a>
      <a href="/admin/clienti.php" class="sidebar-link"><span class="sidebar-icon">👥</span> Clienti</a>
      <a href="/admin/fatture.php" class="sidebar-link active"><span class="sidebar-icon">🧾</span> Fatture</a>
      <a href="/admin/prenotazioni.php" class="sidebar-link"><span class="sidebar-icon">📅</span> Prenotazioni</a>
      <a href="/admin/messaggi.php" class="sidebar-link"><span class="sidebar-icon">✉️</span> Messaggi</a>
      <a href="/admin/report.php" class="sidebar-link"><span class="sidebar-icon">📈</span> Report</a>
      <div style="border-top:1px solid var(--line); margin:12px 0;"></div>
      <a href="/clienti/logout.php" class="sidebar-link" style="color:#c62828;"><span class="sidebar-icon">🚪</span> Logout</a>
    </div>
    <div>
      <?php if (isset($_GET['ok'])): ?>
        <div class="alert alert-success">✅ Stato pagamento aggiornato.</div>
      <?php endif; ?>
      <div class="dashboard-grid" style="margin-bottom:24px;">
        <div class="dash-stat">
          <div class="dash-stat-icon icon-blue">💶</div>
          <div><span class="dash-stat-num">€<?= number_format($tot_fatturato,2,',','.') ?></span><span class="dash-stat-label">Fatturato totale</span></div>
        </div>
        <div class="dash-stat">
          <div class="dash-stat-icon icon-green">✅</div>
          <div><span class="dash-stat-num">€<?= number_format($tot_pagato,2,',','.') ?></span><span class="dash-stat-label">Incassato</span></div>
        </div>
        <div class="dash-stat">
          <div class="dash-stat-icon icon-amber">⏳</div>
          <div><span class="dash-stat-num">€<?= number_format($tot_pending,2,',','.') ?></span><span class="dash-stat-label">In attesa</span></div>
        </div>
      </div>
      <div class="table-wrap">
        <table>
          <thead>
            <tr><th>#</th><th>Cliente</th><th>Servizio</th><th>Importo</th><th>Data</th><th>Stato</th><th>Azione</th></tr>
          </thead>
          <tbody>
            <?php if ($result->num_rows > 0):
              while ($row = $result->fetch_assoc()):
                $badge = $row['stato_pagamento'] === 'pagata' ? 'badge-green' : 'badge-orange';
            ?>
            <tr>
              <td data-label="#">#<?= $row['id'] ?></td>
              <td data-label="Cliente"><?= htmlspecialchars($row['nome'].' '.$row['cognome']) ?></td>
              <td data-label="Servizio"><?= htmlspecialchars($row['nome_servizio']) ?></td>
              <td data-label="Importo"><strong>€<?= number_format($row['importo'],2,',','.') ?></strong></td>
              <td data-label="Data"><?= date('d/m/Y', strtotime($row['data_fattura'])) ?></td>
              <td data-label="Stato"><span class="badge <?= $badge ?>"><?= htmlspecialchars($row['stato_pagamento']) ?></span></td>
              <td data-label="Azione">
                <?php if ($row['stato_pagamento'] !== 'pagata'): ?>
                  <a href="fatture.php?paga=<?= $row['id'] ?>" style="color:#2e7d32; font-size:13px; font-weight:600;">✅ Segna pagata</a>
                <?php else: ?>
                  <span style="color:var(--ink-light); font-size:13px;">—</span>
                <?php endif; ?>
              </td>
            </tr>
            <?php endwhile; else: ?>
            <tr><td colspan="7" style="text-align:center; padding:32px; color:var(--ink-light);">Nessuna fattura.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</main>

<?php require("../includes/footer.php"); ?>
