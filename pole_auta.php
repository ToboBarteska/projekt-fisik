<?php
require_once "common.php";
$pageTitle = "Auta - sklad a prodej";
include "templates/header.php"; // obsahuje <head>, navbar, sidebar
?>

<div class="content-wrapper">
  <section class="content">
    <div class="container-fluid">
      <div class="card">
        <div class="card-body">
          <h2>Seznam aut – prodej a sklad</h2>

          <?php
          /*
           * Pole - auta
           * Zjistěte kolik aut máte na skladě a počet prodaných kusů
           */

          $cars = array(
              //značka, prodané množství, skladové množství
              array("Volvo", 22, 18),
              array("BMW", 15, 13),
              array("Skoda", 1203, 763),
              array("Hundai", 2143, 329),
              array("Audi", 22, 8),
              array("Porsche", 4, 1),
              array("Saab", 5, 2),
              array("Land Rover", 17, 15)
          );

          echo "<table class='table table-bordered table-striped'>";
          echo "<thead><tr><th>#</th><th>Značka</th><th>Prodané kusy</th><th>Skladové kusy</th></tr></thead>";
          echo "<tbody>";

          $totalSold = 0;
          $totalStock = 0;

          // Výpis řádků tabulky
          foreach ($cars as $index => $car) {
              $brand = $car[0];
              $sold = $car[1];
              $stock = $car[2];
              $totalSold += $sold;
              $totalStock += $stock;

              echo "<tr>";
              echo "<td>" . ($index + 1) . ".</td>";
              echo "<td>$brand</td>";
              echo "<td>$sold</td>";
              echo "<td>$stock</td>";
              echo "</tr>";
          }

          echo "</tbody>";
          echo "<tfoot><tr class='table-primary'><th colspan='2'>Celkem</th><th>$totalSold</th><th>$totalStock</th></tr></tfoot>";
          echo "</table>";
          ?>
        </div>
      </div>
    </div>
  </section>
</div>

<?php
include "templates/footer.php"; // obsahuje footer a zavírací tagy HTML
?>
