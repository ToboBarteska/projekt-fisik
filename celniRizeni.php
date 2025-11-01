<?php
require_once "common.php";  // načte config a funkce
$pageTitle = "Celní řízení";
include "templates/header.php"; // načte hlavičku, navbar a menu

// proměnné pro formulář
$zbozi = $hodnota = $sazbaDPH = "";
$vystup = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $zbozi = htmlspecialchars($_POST["zbozi"]);
    $hodnota = floatval($_POST["hodnota"]);
    $sazbaDPH = floatval($_POST["sazbaDPH"]);

    // Výpočty
    $clo = $hodnota * 0.02;
    $dph = ($hodnota + $clo) * ($sazbaDPH / 100);
    $poplatek = 90;
    $celkoveNaklady = $hodnota + $clo + $dph + $poplatek;
    $nakladyNaPorizeni = $hodnota + $clo + $dph;

    // Alert úspěchu
    echo '
    <div class="alert alert-success alert-dismissible">
      <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
      <h5><i class="icon fas fa-check"></i> Úspěch!</h5>
      Formulář byl úspěšně odeslán.
    </div>';

    // Výpis výsledků v popisném seznamu
    $vystup = "
    <div class='col-md-6'>
      <div class='card'>
        <div class='card-header'><h3 class='card-title'>Výsledek</h3></div>
        <div class='card-body'>
          <dl class='row'>
            <dt class='col-sm-4'>Název zboží</dt><dd class='col-sm-8'>$zbozi</dd>
            <dt class='col-sm-4'>Sazba DPH</dt><dd class='col-sm-8'>$sazbaDPH %</dd>
            <dt class='col-sm-4'>DPH</dt><dd class='col-sm-8'>" . number_format($dph, 2, ',', ' ') . " Kč</dd>
            <dt class='col-sm-4'>Clo</dt><dd class='col-sm-8'>" . number_format($clo, 2, ',', ' ') . " Kč</dd>
            <dt class='col-sm-4'>Celkové náklady k úhradě</dt><dd class='col-sm-8'>" . number_format($celkoveNaklady, 2, ',', ' ') . " Kč</dd>
            <dt class='col-sm-4'>Náklady na pořízení</dt><dd class='col-sm-8'>" . number_format($nakladyNaPorizeni, 2, ',', ' ') . " Kč</dd>
          </dl>
        </div>
      </div>
    </div>";
}

echo $vystup;
?>

<!-- Formulář -->
<div class="col-md-6">
  <div class="card">
    <div class="card-body">
      <form method="post" action="">
        <div class="form-group">
          <label>Název zboží:</label>
          <input type="text" name="zbozi" class="form-control" value="<?php echo $zbozi; ?>" required>
        </div>
        <div class="form-group">
          <label>Hodnota zboží (Kč):</label>
          <input type="number" step="0.01" name="hodnota" class="form-control" value="<?php echo $hodnota; ?>" required>
        </div>
        <div class="form-group">
          <label>Sazba DPH:</label>
          <select name="sazbaDPH" class="form-control" required>
            <option value="15" <?php if($sazbaDPH==15) echo "selected"; ?>>15 %</option>
            <option value="21" <?php if($sazbaDPH==21) echo "selected"; ?>>21 %</option>
          </select>
        </div>
        <input type="submit" value="Spočítat" class="btn btn-primary">
      </form>
    </div>
  </div>
</div>

<?php include "templates/footer.php"; // načte patičku a skripty ?>
