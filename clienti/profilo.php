<?php
require("../includes/auth_check.php");
require("../config/database.php");

$uid = $_SESSION['user_id'];
$sql = "SELECT nome, cognome, email, telefono, ruolo FROM utenti WHERE id = $uid";
$utente = $conn->query($sql)->fetch_assoc();
$iniziale = strtoupper(substr($utente['nome'], 0, 1));

require("../includes/header.php");
?>

<div class="page-header">
  <div class="page-header-inner">
    <h2>👤 Il mio profilo</h2>
    <p>I tuoi dati personali</p>
  </div>
</div>

<main>
  <div class="profile-card">
    <div class="profile-avatar"><?= $iniziale ?></div>
    <div class="profile-info" style="flex:1;">
      <h3 style="font-family:'Playfair Display',serif; font-size:24px; color:var(--slate); margin-bottom:20px;">
        <?= htmlspecialchars($utente['nome'] . ' ' . $utente['cognome']) ?>
      </h3>
      <table>
        <tr>
          <td>Nome</td>
          <td><?= htmlspecialchars($utente['nome']) ?></td>
        </tr>
        <tr>
          <td>Cognome</td>
          <td><?= htmlspecialchars($utente['cognome']) ?></td>
        </tr>
        <tr>
          <td>Email</td>
          <td><?= htmlspecialchars($utente['email']) ?></td>
        </tr>
        <tr>
          <td>Telefono</td>
          <td><?= htmlspecialchars($utente['telefono'] ?: '—') ?></td>
        </tr>
        <tr>
          <td>Ruolo</td>
          <td><span class="badge badge-blue"><?= htmlspecialchars($utente['ruolo']) ?></span></td>
        </tr>
      </table>
    </div>
  </div>

  <div class="alert alert-info" style="margin-top:24px;">
    ℹ️ Per modificare i tuoi dati o la password, contatta il supporto all'indirizzo <strong>info@silvercare.it</strong>
  </div>
</main>

<?php require("../includes/footer.php"); ?>
