<?php
require("../includes/auth_check.php");
if ($_SESSION['ruolo'] != 'admin') { header("Location: ../login.php"); exit(); }
require("../config/database.php");

if (isset($_GET['id']) && isset($_GET['stato'])) {
    $id    = (int)$_GET['id'];
    $stato = $_GET['stato'];
    $stati_validi = ['in attesa','in corso','completata','annullata'];
    if (in_array($stato, $stati_validi)) {
        $conn->query("UPDATE prenotazioni SET stato='$stato' WHERE id=$id");
    }
    header("Location: prenotazioni.php?ok=1");
    exit();
}

$result = $conn->query("SELECT p.id, u.nome, u.cognome, s.nome_servizio, p.data_servizio, p.stato
    FROM prenotazioni p
    JOIN utenti u ON p.id_cliente=u.id
    JOIN servizi s ON p.id_servizio=s.id
    ORDER BY p.data_servizio DESC");

require("../includes/header.php");
?>

<div class="page-header">
  <div class="page-header-inner">
    <h2>📅 Gestione prenotazioni</h2>
    <p>Visualizza e aggiorna lo stato di tutte le prenotazioni</p>
  </div>
</div>

<main>
  <div style="display:grid; grid-template-columns:230px 1fr; gap:28px; align-items:start;">
    <div class="admin-sidebar">
      <div class="sidebar-title">Menu Admin</div>
      <a href="/admin/dashboard.php" class="sidebar-link"><span class="sidebar-icon">📊</span> Dashboard</a>
      <a href="/admin/clienti.php" class="sidebar-link"><span class="sidebar-icon">👥</span> Clienti</a>
      <a href="/admin/fatture.php" class="sidebar-link"><span class="sidebar-icon">🧾</span> Fatture</a>
      <a href="/admin/prenotazioni.php" class="sidebar-link active"><span class="sidebar-icon">📅</span> Prenotazioni</a>
      <a href="/admin/messaggi.php" class="sidebar-link"><span class="sidebar-icon">✉️</span> Messaggi</a>
      <a href="/admin/report.php" class="sidebar-link"><span class="sidebar-icon">📈</span> Report</a>
      <div style="border-top:1px solid var(--line); margin:12px 0;"></div>
      <a href="/clienti/logout.php" class="sidebar-link" style="color:#c62828;"><span class="sidebar-icon">🚪</span> Logout</a>
    </div>
    <div>
      <?php if (isset($_GET['ok'])): ?>
        <div class="alert alert-success">✅ Stato aggiornato.</div>
      <?php endif; ?>
      <div class="table-wrap">
        <table>
          <thead>
            <tr><th>#</th><th>Cliente</th><th>Servizio</th><th>Data</th><th>Stato</th><th>Cambia stato</th></tr>
          </thead>
          <tbody>
            <?php if ($result->num_rows > 0):
              while ($r = $result->fetch_assoc()):
                $badge = match($r['stato']) {
                  'completata' => 'badge-green', 'in corso' => 'badge-blue',
                  'in attesa' => 'badge-orange', 'annullata' => 'badge-red', default => 'badge-gray'
                };
            ?>
            <tr>
              <td data-label="#"><?= $r['id'] ?></td>
              <td data-label="Cliente"><?= htmlspecialchars($r['nome'].' '.$r['cognome']) ?></td>
              <td data-label="Servizio"><?= htmlspecialchars($r['nome_servizio']) ?></td>
              <td data-label="Data"><?= date('d/m/Y', strtotime($r['data_servizio'])) ?></td>
              <td data-label="Stato"><span class="badge <?= $badge ?>"><?= htmlspecialchars($r['stato']) ?></span></td>
              <td data-label="Cambia stato" style="font-size:13px;">
                <?php foreach(['in attesa','in corso','completata','annullata'] as $s):
                  if ($s !== $r['stato']): ?>
                  <a href="prenotazioni.php?id=<?= $r['id'] ?>&stato=<?= urlencode($s) ?>"
                     style="margin-right:6px; color:var(--steel); font-weight:600;"><?= $s ?></a>
                <?php endif; endforeach; ?>
              </td>
            </tr>
            <?php endwhile; else: ?>
            <tr><td colspan="6" style="text-align:center; padding:32px; color:var(--ink-light);">Nessuna prenotazione.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</main>

<?php require("../includes/footer.php"); ?>
