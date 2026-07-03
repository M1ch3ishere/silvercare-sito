<?php
session_start();
require("config/database.php");

$errore = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $conn->prepare("SELECT * FROM utenti WHERE email = ? LIMIT 1");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $utente = $result->fetch_assoc();
        if (password_verify($password, $utente['password'])) {
            $_SESSION['user_id'] = $utente['id'];
            $_SESSION['ruolo']   = $utente['ruolo'];
            $_SESSION['nome']    = $utente['nome'];
            if ($utente['ruolo'] === 'admin') {
                header("Location: admin/dashboard.php");
            } else {
                header("Location: clienti/dashboard.php");
            }
            exit();
        } else {
            $errore = "Password non corretta.";
        }
    } else {
        $errore = "Nessun account trovato con questa email.";
    }
}
require("includes/header.php");
?>

<div class="page-header">
  <div class="page-header-inner">
    <h2>Accedi al tuo account</h2>
    <p>Bentornato in SilverCare</p>
  </div>
</div>

<main>
  <div class="form-wrap">
    <div style="text-align:center; margin-bottom:28px;">
      <div style="font-size:48px; margin-bottom:8px;">🌿</div>
      <h3 style="font-family:'Playfair Display',serif; color:var(--slate);">Accedi</h3>
      <p style="font-size:14px; color:var(--text-light);">Inserisci le tue credenziali per continuare</p>
    </div>

    <?php if ($errore): ?>
      <div class="alert alert-error">⚠️ <?= htmlspecialchars($errore) ?></div>
    <?php endif; ?>

    <form method="post" action="login.php">
      <div class="form-group">
        <label>Indirizzo Email</label>
        <input type="email" name="email" placeholder="tua@email.it" required autocomplete="email">
      </div>
      <div class="form-group">
        <label>Password</label>
        <input type="password" name="password" placeholder="••••••••" required autocomplete="current-password">
      </div>
      <button type="submit" class="btn-submit">Accedi →</button>
    </form>

    <p style="text-align:center; margin-top:20px; font-size:15px; color:var(--text-light);">
      Non hai ancora un account?
      <a href="/registrazione.php" style="color:var(--amber); font-weight:600;">Registrati gratis</a>
    </p>
  </div>
</main>

<?php require("includes/footer.php"); ?>
