<?php
require("../includes/auth_check.php");
require("../config/database.php");

$msg_ok = '';
$msg_err = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['prenota'])) {
    $id_cliente  = $_SESSION['user_id'];
    $id_servizio = (int)$_POST['id_servizio'];
    $data_servizio = $_POST['data_servizio'];
    $stato = 'in attesa';

    $stmt = $conn->prepare("INSERT INTO prenotazioni (id_cliente, id_servizio, data_servizio, stato) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("iiss", $id_cliente, $id_servizio, $data_servizio, $stato);
    if ($stmt->execute()) {
        $id_prenotazione = $conn->insert_id;
        $res = $conn->query("SELECT prezzo FROM servizi WHERE id=$id_servizio");
        $prezzo = $res->fetch_assoc()['prezzo'];
        $conn->query("INSERT INTO fatture (id_cliente, id_prenotazione, importo, data_fattura, stato_pagamento)
            VALUES ($id_cliente, $id_prenotazione, $prezzo, NOW(), 'non pagata')");
        $msg_ok = "Prenotazione creata con successo! La fattura è disponibile nella sezione Fatture.";
    } else {
        $msg_err = "Errore durante la prenotazione.";
    }
    $stmt->close();
}

if (isset($_GET['annulla'])) {
    $id_ann = (int)$_GET['annulla'];
    $uid = $_SESSION['user_id'];
    $conn->query("UPDATE prenotazioni SET stato='annullata' WHERE id=$id_ann AND id_cliente=$uid AND stato='in attesa'");
}

$uid = $_SESSION['user_id'];
$servizi = $conn->query("SELECT id, nome_servizio, prezzo FROM servizi");
$pren = $conn->query("SELECT p.id, s.nome_servizio, p.data_servizio, p.stato, s.prezzo
    FROM prenotazioni p JOIN servizi s ON p.id_servizio=s.id
    WHERE p.id_cliente=$uid ORDER BY p.data_servizio DESC");

require("../includes/header.php");
?>

<div class="page-header">
  <div class="page-header-inner">
    <h2>📅 Le mie prenotazioni</h2>
    <p>Gestisci e prenota i tuoi servizi di assistenza</p>
  </div>
</div>

<main>
  <?php if ($msg_ok): ?><div class="alert alert-success">✅ <?= htmlspecialchars($msg_ok) ?></div><?php endif; ?>
  <?php if ($msg_err): ?><div class="alert alert-error">⚠️ <?= htmlspecialchars($msg_err) ?></div><?php endif; ?>

  <div class="card" style="margin-bottom:32px;">
    <h3 style="margin-bottom:4px;">➕ Nuova prenotazione</h3>
    <p style="color:var(--ink-light); font-size:14px; margin-bottom:20px;">Scegli il servizio e la data desiderata.</p>
    <form method="post" action="prenotazioni.php" style="display:grid; grid-template-columns:1fr 1fr auto; gap:16px; align-items:end; flex-wrap:wrap;">
      <div class="form-group" style="margin-bottom:0;">
        <label>Servizio</label>
        <select name="id_servizio" required>
          <?php while ($s = $servizi->fetch_assoc()): ?>
            <option value="<?= $s['id'] ?>"><?= htmlspecialchars($s['nome_servizio']) ?> — €<?= number_format($s['prezzo'],2,',','.') ?></option>
          <?php endwhile; ?>
        </select>
      </div>
      <div class="form-group" style="margin-bottom:0;">
        <label>Data del servizio</label>
        <input type="date" name="data_servizio" required min="<?= date('Y-m-d') ?>">
      </div>
      <button type="submit" name="prenota" class="btn-amber" style="width:auto; padding:12px 28px; white-space:nowrap;">Prenota</button>
    </form>
  </div>

  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>#</th>
          <th>Servizio</th>
          <th>Data</th>
          <th>Importo</th>
          <th>Stato</th>
          <th>Azione</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($pren->num_rows > 0):
          while ($r = $pren->fetch_assoc()):
            $badge = match($r['stato']) {
              'completata' => 'badge-green',
              'in corso'   => 'badge-blue',
              'in attesa'  => 'badge-orange',
              'annullata'  => 'badge-red',
              default      => 'badge-gray'
            };
        ?>
        <tr>
          <td data-label="#"><?= $r['id'] ?></td>
          <td data-label="Servizio"><strong><?= htmlspecialchars($r['nome_servizio']) ?></strong></td>
          <td data-label="Data"><?= date('d/m/Y', strtotime($r['data_servizio'])) ?></td>
          <td data-label="Importo">€<?= number_format($r['prezzo'],2,',','.') ?></td>
          <td data-label="Stato"><span class="badge <?= $badge ?>"><?= htmlspecialchars($r['stato']) ?></span></td>
          <td data-label="Azione">
            <?php if ($r['stato'] === 'in attesa'): ?>
              <a href="prenotazioni.php?annulla=<?= $r['id'] ?>"
                 onclick="return confirm('Vuoi annullare questa prenotazione?')"
                 style="color:#c62828; font-size:13px; font-weight:600;">Annulla</a>
            <?php else: ?>
              <span style="color:var(--ink-light); font-size:13px;">—</span>
            <?php endif; ?>
          </td>
        </tr>
        <?php endwhile; else: ?>
        <tr><td colspan="6" style="text-align:center; color:var(--ink-light); padding:32px;">Nessuna prenotazione ancora.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</main>

<?php require("../includes/footer.php"); ?>
