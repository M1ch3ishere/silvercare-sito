<?php require("includes/header.php"); ?>

<div class="page-header">
  <div class="page-header-inner">
    <h2>Contattaci</h2>
    <p>Siamo qui per rispondere a ogni tua domanda</p>
  </div>
</div>

<main>
  <div class="contact-grid">
    <div class="contact-info-box">
      <h3>Dove siamo</h3>
      <div class="contact-item">
        <div class="contact-item-icon">📍</div>
        <div>
          <div class="contact-item-title">Indirizzo</div>
          <div class="contact-item-value">Via Roma 10<br>10100 Torino (TO)</div>
        </div>
      </div>
      <div class="contact-item">
        <div class="contact-item-icon">📞</div>
        <div>
          <div class="contact-item-title">Telefono</div>
          <div class="contact-item-value">+39 011 123 4567</div>
        </div>
      </div>
      <div class="contact-item">
        <div class="contact-item-icon">✉️</div>
        <div>
          <div class="contact-item-title">Email</div>
          <div class="contact-item-value">info@silvercare.it</div>
        </div>
      </div>
      <div class="contact-item">
        <div class="contact-item-icon">🕐</div>
        <div>
          <div class="contact-item-title">Orari</div>
          <div class="contact-item-value">Lun–Ven: 8:00–18:00<br>Sab: 9:00–13:00</div>
        </div>
      </div>
    </div>
    <div>
      <div class="card">
        <h3 style="margin-bottom: 20px;">Inviaci un messaggio</h3>
        <div class="form-wrap" style="max-width:100%; box-shadow:none; border:none; padding:0;">
          <div class="form-group">
            <label>Nome e Cognome</label>
            <input type="text" placeholder="Es. Mario Rossi">
          </div>
          <div class="form-group">
            <label>Email</label>
            <input type="email" placeholder="tua@email.it">
          </div>
          <div class="form-group">
            <label>Oggetto</label>
            <input type="text" placeholder="Di cosa hai bisogno?">
          </div>
          <div class="form-group">
            <label>Messaggio</label>
            <textarea placeholder="Descrivi la situazione e le esigenze della persona da assistere..."></textarea>
          </div>
          <button class="btn-submit">Invia il messaggio ✉️</button>
          <p style="font-size:13px; color:var(--text-light); margin-top:12px; text-align:center;">Ti risponderemo entro 24 ore lavorative.</p>
        </div>
      </div>
    </div>
  </div>
</main>

<?php require("includes/footer.php"); ?>
