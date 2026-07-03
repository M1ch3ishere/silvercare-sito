<?php
require("../includes/auth_check.php");
require("../config/database.php");

$nome = $_SESSION['nome'] ?? 'Cliente';

// Messaggi
$msg_ok = '';
$msg_err = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['invia_messaggio'])) {
    $id_cliente = $_SESSION['user_id'];
    $oggetto    = trim($_POST['oggetto']);
    $messaggio  = trim($_POST['messaggio']);

    $stmt = $conn->prepare("INSERT INTO messaggi_clienti (id_cliente, oggetto, messaggio) VALUES (?, ?, ?)");
    $stmt->bind_param("iss", $id_cliente, $oggetto, $messaggio);
    if ($stmt->execute()) {
        $msg_ok = "Messaggio inviato con successo!";
    } else {
        $msg_err = "Errore nell'invio del messaggio.";
    }
    $stmt->close();
}

// Statistiche
$uid = $_SESSION['user_id'];
$tot_pren = $conn->query("SELECT COUNT(*) AS t FROM prenotazioni WHERE id_cliente=$uid")->fetch_assoc()['t'];
$tot_fatt = $conn->query("SELECT COUNT(*) AS t FROM fatture WHERE id_cliente=$uid")->fetch_assoc()['t'];
$imp_pend = $conn->query("SELECT COALESCE(SUM(importo),0) AS t FROM fatture WHERE id_cliente=$uid AND stato_pagamento='non pagata'")->fetch_assoc()['t'];

// Ultima prenotazione
$ult = $conn->query("SELECT p.data_servizio, s.nome_servizio, p.stato
    FROM prenotazioni p JOIN servizi s ON p.id_servizio=s.id
    WHERE p.id_cliente=$uid ORDER BY p.data_servizio DESC LIMIT 1")->fetch_assoc();

require("../includes/header.php");
?>

<div class="page-header">
  <div class="page-header-inner">
    <h2>Ciao, <?= htmlspecialchars($nome) ?>! 👋</h2>
    <p>Benvenuto nella tua area personale SilverCare</p>
  </div>
</div>

<main>

  <!-- STATS -->
  <div class="dashboard-grid">
    <div class="dash-stat">
      <div class="dash-stat-icon icon-blue">📅</div>
      <div class="dash-stat-info">
        <span class="dash-stat-num"><?= $tot_pren ?></span>
        <span class="dash-stat-label">Prenotazioni totali</span>
      </div>
    </div>
    <div class="dash-stat">
      <div class="dash-stat-icon icon-green">🧾</div>
      <div class="dash-stat-info">
        <span class="dash-stat-num"><?= $tot_fatt ?></span>
        <span class="dash-stat-label">Fatture emesse</span>
      </div>
    </div>
    <div class="dash-stat">
      <div class="dash-stat-icon icon-amber">💶</div>
      <div class="dash-stat-info">
        <span class="dash-stat-num">€<?= number_format($imp_pend, 2, ',', '.') ?></span>
        <span class="dash-stat-label">Da pagare</span>
      </div>
    </div>
    <div class="dash-stat">
      <div class="dash-stat-icon icon-purple">✅</div>
      <div class="dash-stat-info">
        <span class="dash-stat-num"><?= $ult ? htmlspecialchars($ult['stato']) : '—' ?></span>
        <span class="dash-stat-label">Stato ultimo servizio</span>
      </div>
    </div>
  </div>

  <!-- QUICK LINKS -->
  <div class="quick-actions">
    <a href="/clienti/prenotazioni.php" class="qa-link">
      <span class="qa-link-icon">📅</span>
      <div>
        <div class="qa-link-title">Le mie prenotazioni</div>
        <div class="qa-link-desc">Visualizza e gestisci</div>
      </div>
    </a>
    <a href="/clienti/fatture.php" class="qa-link">
      <span class="qa-link-icon">🧾</span>
      <div>
        <div class="qa-link-title">Le mie fatture</div>
        <div class="qa-link-desc">Storico pagamenti</div>
      </div>
    </a>
    <a href="/clienti/profilo.php" class="qa-link">
      <span class="qa-link-icon">👤</span>
      <div>
        <div class="qa-link-title">Il mio profilo</div>
        <div class="qa-link-desc">Dati personali</div>
      </div>
    </a>
    <a href="/servizi.php" class="qa-link">
      <span class="qa-link-icon">🏠</span>
      <div>
        <div class="qa-link-title">Scopri i servizi</div>
        <div class="qa-link-desc">Tutti i servizi disponibili</div>
      </div>
    </a>
  </div>

  <?php if ($ult): ?>
  <!-- ULTIMA PRENOTAZIONE -->
  <div class="card" style="margin-bottom:28px;">
    <h3 style="margin-bottom:14px;">📋 Ultima prenotazione</h3>
    <p><strong>Servizio:</strong> <?= htmlspecialchars($ult['nome_servizio']) ?></p>
    <p><strong>Data:</strong> <?= date('d/m/Y', strtotime($ult['data_servizio'])) ?></p>
    <p><strong>Stato:</strong>
      <?php
        $badge = match($ult['stato']) {
          'completata' => 'badge-green',
          'in corso'   => 'badge-blue',
          'in attesa'  => 'badge-orange',
          'annullata'  => 'badge-red',
          default      => 'badge-gray'
        };
      ?>
      <span class="badge <?= $badge ?>"><?= htmlspecialchars($ult['stato']) ?></span>
    </p>
  </div>
  <?php endif; ?>

  <!-- FORM MESSAGGIO -->
  <div class="card">
    <h3 style="margin-bottom:4px;">✉️ Scrivici un messaggio</h3>
    <p style="color:var(--text-light); font-size:14px; margin-bottom:20px;">Il nostro team ti risponderà entro 24 ore.</p>

    <?php if ($msg_ok): ?><div class="alert alert-success">✅ <?= $msg_ok ?></div><?php endif; ?>
    <?php if ($msg_err): ?><div class="alert alert-error">⚠️ <?= $msg_err ?></div><?php endif; ?>

    <form method="post" action="dashboard.php" style="max-width:500px;">
      <div class="form-group">
        <label>Oggetto</label>
        <input type="text" name="oggetto" placeholder="Es. Richiesta informazioni" required>
      </div>
      <div class="form-group">
        <label>Messaggio</label>
        <textarea name="messaggio" rows="4" placeholder="Scrivi qui il tuo messaggio..." required></textarea>
      </div>
      <button type="submit" name="invia_messaggio" class="btn-submit" style="max-width:200px;">Invia ✉️</button>
    </form>
  </div>

</main>

<?php require("../includes/footer.php"); ?>
