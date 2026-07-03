<?php
require("config/database.php");

$messaggio = '';
$tipo = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome     = trim($_POST['nome'] ?? '');
    $cognome  = trim($_POST['cognome'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $telefono = trim($_POST['telefono'] ?? '');
    $password = $_POST['password'] ?? '';
    $password2= $_POST['password2'] ?? '';

    if ($password !== $password2) {
        $messaggio = "Le password non coincidono.";
        $tipo = 'error';
    } elseif (strlen($password) < 6) {
        $messaggio = "La password deve essere di almeno 6 caratteri.";
        $tipo = 'error';
    } else {
        $password_hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO utenti (nome, cognome, email, telefono, password) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $nome, $cognome, $email, $telefono, $password_hash);
        if ($stmt->execute()) {
            $messaggio = "Registrazione completata! Ora puoi <a href='login.php'>accedere</a>.";
            $tipo = 'success';
        } else {
            $messaggio = "Errore: email già registrata o dati non validi.";
            $tipo = 'error';
        }
    }
}
require("includes/header.php");
?>

<div class="page-header">
  <div class="page-header-inner">
    <h2>Crea il tuo account</h2>
    <p>Registrati gratuitamente e accedi a tutti i servizi SilverCare</p>
  </div>
</div>

<main>
  <div class="form-wrap" style="max-width:560px;">
    <div style="text-align:center; margin-bottom:28px;">
      <div style="font-size:48px; margin-bottom:8px;">🌿</div>
      <h3 style="font-family:'Playfair Display',serif; color:var(--slate);">Registrazione</h3>
      <p style="font-size:14px; color:var(--text-light);">Compila i campi per creare il tuo account</p>
    </div>

    <?php if ($messaggio): ?>
      <div class="alert alert-<?= $tipo === 'success' ? 'success' : 'error' ?>">
        <?= $tipo === 'success' ? '✅' : '⚠️' ?> <?= $messaggio ?>
      </div>
    <?php endif; ?>

    <form method="post" action="registrazione.php">
      <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
        <div class="form-group">
          <label>Nome</label>
          <input type="text" name="nome" placeholder="Mario" required>
        </div>
        <div class="form-group">
          <label>Cognome</label>
          <input type="text" name="cognome" placeholder="Rossi" required>
        </div>
      </div>
      <div class="form-group">
        <label>Email</label>
        <input type="email" name="email" placeholder="mario@email.it" required>
      </div>
      <div class="form-group">
        <label>Telefono <span style="font-weight:400; color:var(--text-light);">(opzionale)</span></label>
        <input type="text" name="telefono" placeholder="+39 333 000 0000">
      </div>
      <div class="form-group">
        <label>Password</label>
        <input type="password" name="password" placeholder="Min. 6 caratteri" required>
      </div>
      <div class="form-group">
        <label>Conferma Password</label>
        <input type="password" name="password2" placeholder="Ripeti la password" required>
      </div>
      <button type="submit" class="btn-amber">Crea account gratuito →</button>
    </form>

    <p style="text-align:center; margin-top:20px; font-size:15px; color:var(--text-light);">
      Hai già un account?
      <a href="/login.php" style="color:var(--amber); font-weight:600;">Accedi</a>
    </p>
  </div>
</main>

<?php require("includes/footer.php"); ?>
