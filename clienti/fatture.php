<?php
require("../includes/auth_check.php");
require("../config/database.php");

$uid = $_SESSION['user_id'];

$sql = "SELECT f.id, s.nome_servizio, f.importo, f.data_fattura, f.stato_pagamento
        FROM fatture f
        JOIN prenotazioni p ON f.id_prenotazione = p.id
        JOIN servizi s ON p.id_servizio = s.id
        WHERE f.id_cliente = $uid
        ORDER BY f.data_fattura DESC";
$result = $conn->query($sql);

$totale_pagato  = $conn->query("SELECT COALESCE(SUM(importo),0) AS t FROM fatture WHERE id_cliente=$uid AND stato_pagamento='pagata'")->fetch_assoc()['t'];
$totale_pending = $conn->query("SELECT COALESCE(SUM(importo),0) AS t FROM fatture WHERE id_cliente=$uid AND stato_pagamento='non pagata'")->fetch_assoc()['t'];

require("../includes/header.php");
?>

<div class="page-header">
  <div class="page-header-inner">
    <h2>🧾 Le mie fatture</h2>
    <p>Storico completo dei tuoi pagamenti</p>
  </div>
</div>

<main>
  <div class="dashboard-grid" style="margin-bottom:32px;">
    <div class="dash-stat">
      <div class="dash-stat-icon icon-green">✅</div>
      <div class="dash-stat-info">
        <span class="dash-stat-num">€<?= number_format($totale_pagato,2,',','.') ?></span>
        <span class="dash-stat-label">Totale pagato</span>
      </div>
    </div>
    <div class="dash-stat">
      <div class="dash-stat-icon icon-amber">⏳</div>
      <div class="dash-stat-info">
        <span class="dash-stat-num">€<?= number_format($totale_pending,2,',','.') ?></span>
        <span class="dash-stat-label">Da pagare</span>
      </div>
    </div>
  </div>

  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>N° Fattura</th>
          <th>Servizio</th>
          <th>Importo</th>
          <th>Data</th>
          <th>Stato pagamento</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($result->num_rows > 0):
          while ($row = $result->fetch_assoc()):
            $badge = $row['stato_pagamento'] === 'pagata' ? 'badge-green' : 'badge-orange';
        ?>
        <tr>
          <td data-label="N° Fattura"><strong>#<?= $row['id'] ?></strong></td>
          <td data-label="Servizio"><?= htmlspecialchars($row['nome_servizio']) ?></td>
          <td data-label="Importo"><strong>€<?= number_format($row['importo'],2,',','.') ?></strong></td>
          <td data-label="Data"><?= date('d/m/Y', strtotime($row['data_fattura'])) ?></td>
          <td data-label="Stato"><span class="badge <?= $badge ?>"><?= htmlspecialchars($row['stato_pagamento']) ?></span></td>
        </tr>
        <?php endwhile; else: ?>
        <tr><td colspan="5" style="text-align:center; color:var(--ink-light); padding:32px;">Nessuna fattura presente.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</main>

<?php require("../includes/footer.php"); ?>
