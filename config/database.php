<?php
// =============================================
//  CREDENZIALI DATABASE — ALTERVISTA
//  Sostituisci i valori con quelli che trovi
//  nel pannello Altervista > Database MySQL
// =============================================

$host     = "localhost";
$dbname   = "my_TUONOMEUTENTE_db";   // <-- cambia con il tuo nome db
$username = "TUONOMEUTENTE";          // <-- cambia con il tuo username
$password = "TUAPASSWORD";            // <-- cambia con la tua password

$conn = new mysqli($host, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connessione fallita: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");
?>
