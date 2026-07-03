<?php
require("../includes/auth_check.php");
if ($_SESSION['ruolo'] != 'admin') { header("Location: ../login.php"); exit(); }
require("../config/database.php");

if (isset($_GET['elimina'])) {
    $id = (int)$_GET['elimina'];
    $conn->query("DELETE FROM fatture WHERE id_cliente=$id");
    $conn->query("DELETE FROM prenotazioni WHERE id_cliente=$id");
    $conn->query("DELETE FROM messaggi_clienti WHERE id_cliente=$id");
    $conn->query("DELETE FROM utenti WHERE id=$id AND ruolo='cliente'");
    header("Location: clienti.php?deleted=1");
    exit();
}

$result = $conn->query("SELECT id, nome, cognome, email, telefono FROM utenti WHERE ruolo='cliente' ORDER BY cognome");
require("../includes/header.php");
?>

<div class="page-header">
  <div class="page-header-inner">
    <h2>👥 Clienti registrati</h2>
    <p>Gestione anagrafica clienti</p>
  </div>
</div>

<main>
  <div style="display:grid; grid-template-columns:230px 1fr; gap:28px; align-items:start;">
    <div class="admin-sidebar">
      <div class="sidebar-title">Menu Admin</div>
      <a href="/admin/dashboard.php" class="sidebar-link"><span class="sidebar-icon">📊</span> Dashboard</a>
      <a href="/admin/clienti.php" class="sidebar-link active"><span class="sidebar-icon">👥</span> Clienti</a>
      <a href="/admin/fatture.php" class="sidebar-link"><span class="sidebar-icon">🧾</span> Fatture</a>
      <a href="/admin/prenotazioni.php" class="sidebar-link"><span class="sidebar-icon">📅</span> Prenotazioni</a>
      <a href="/admin/messaggi.php" class="sidebar-link"><span class="sidebar-icon">✉️</span> Messaggi</a>
      <a href="/admin/report.php" class="sidebar-link"><span class="sidebar-icon">📈</span> Report</a>
      <div style="border-top:1px solid var(--line); margin:12px 0;"></div>
      <a href="/clienti/logout.php" class="sidebar-link" style="color:#c62828;"><span class="sidebar-icon">🚪</span> Logout</a>
    </div>
    <div>
      <?php if (isset($_GET['deleted'])): ?>
        <div class="alert alert-success">✅ Cliente eliminato correttamente.</div>
      <?php endif; ?>
      <div class="table-wrap">
        <table>
          <thead>
            <tr><th>#</th><th>Nome</th><th>Email</th><th>Telefono</th><th>Azioni</th></tr>
          </thead>
          <tbody>
            <?php if ($result->num_rows > 0):
              while ($row = $result->fetch_assoc()): ?>
            <tr>
              <td data-label="#"><?= $row['id'] ?></td>
              <td data-label="Nome"><strong><?= htmlspecialchars($row['nome'].' '.$row['cognome']) ?></strong></td>
              <td data-label="Email"><?= htmlspecialchars($row['email']) ?></td>
              <td data-label="Telefono"><?= htmlspecialchars($row['telefono'] ?: '—') ?></td>
              <td data-label="Azioni">
                <a href="clienti.php?elimina=<?= $row['id'] ?>"
                   onclick="return confirm('Eliminare questo cliente e tutti i suoi dati?')"
                   style="color:#c62828; font-size:13px; font-weight:600;">🗑 Elimina</a>
              </td>
            </tr>
            <?php endwhile; else: ?>
            <tr><td colspan="5" style="text-align:center; padding:32px; color:var(--ink-light);">Nessun cliente registrato.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</main>

<?php require("../includes/footer.php"); ?>
