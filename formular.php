<?php
require_once "common.php"; // načte config a funkce
$pageTitle = "Formulář";
include "templates/header.php"; // obsahuje celý HTML head, navbar, sidebar atd.

// Zkontrolujeme, jestli byl formulář odeslán
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Načteme hodnoty z formuláře
    $jmeno = htmlspecialchars($_POST["jmeno"]);
    $prijmeni = htmlspecialchars($_POST["prijmeni"]);
    $vek = htmlspecialchars($_POST["vek"]);
    $email = htmlspecialchars($_POST["email"]);
    $heslo = htmlspecialchars($_POST["heslo"]);

    // Vypíšeme zadané údaje
    echo "<h2>Do formuláře bylo zadáno:</h2>";
    echo "<ul>";
    echo "<li>Vaše jméno: <strong>$jmeno $prijmeni</strong></li>";
    echo "<li>Věk: <strong>$vek</strong></li>";
    echo "<li>Emailová adresa: <strong>$email</strong></li>";
    echo "</ul>";
}
?>

<!-- Formulář -->
<div class="card">
  <div class="card-body">
    <h2>Vyplňte formulář</h2>
    <form method="post" action="">
        <label>Jméno: <input type="text" name="jmeno" required></label><br><br>
        <label>Příjmení: <input type="text" name="prijmeni" required></label><br><br>
        <label>Věk: <input type="number" name="vek" required></label><br><br>
        <label>Email: <input type="email" name="email" required></label><br><br>
        <label>Heslo: <input type="password" name="heslo" required></label><br><br>
        <input type="submit" value="Odeslat" class="btn btn-primary">
    </form>
  </div>
</div>

<?php
include "templates/footer.php"; // obsahuje footer a zavírací tagy HTML
?>
