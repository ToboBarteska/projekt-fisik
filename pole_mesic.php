<?php
/**
* Asociativní pole
* Deklarujte pole months, které bude mít v hodnotách uložen český název měsíce. Index bude odpovídat pořadovému číslu měsíce.
* a) Za pomocí cyklu zobrazte všechny měsíce.
* b) Za pomocí cyklu zobrazte všechny měsíce z období 6-12.
*/

//reseni

?>

<?php
require_once "common.php";
$pageTitle = "Měsíce v roce";
include "templates/header.php"; // obsahuje <head>, navbar, sidebar
?>

<div class="content-wrapper">
  <section class="content">
    <div class="container-fluid">
      <div class="card">
        <div class="card-body">
          <h2>Asociativní pole – měsíce</h2>

          <?php
          /**
           * Asociativní pole
           * Deklarujte pole months, které bude mít v hodnotách uložen český název měsíce.
           * Index bude odpovídat pořadovému číslu měsíce.
           * a) Za pomocí cyklu zobrazte všechny měsíce.
           * b) Za pomocí cyklu zobrazte všechny měsíce z období 6-12.
           */

          // Deklarace pole měsíců
          $months = array(
              1 => "Leden",
              2 => "Únor",
              3 => "Březen",
              4 => "Duben",
              5 => "Květen",
              6 => "Červen",
              7 => "Červenec",
              8 => "Srpen",
              9 => "Září",
              10 => "Říjen",
              11 => "Listopad",
              12 => "Prosinec"
          );

          // a) Výpis všech měsíců
          echo "<h4>a) Všechny měsíce v roce</h4>";
          echo "<table class='table table-bordered table-striped'>";
          echo "<thead><tr><th>Číslo</th><th>Název měsíce</th></tr></thead><tbody>";

          foreach ($months as $index => $name) {
              echo "<tr><td>$index</td><td>$name</td></tr>";
          }

          echo "</tbody></table>";

          // b) Výpis měsíců 6–12
          echo "<h4 class='mt-4'>b) Měsíce od června do prosince</h4>";
          echo "<table class='table table-bordered table-striped'>";
          echo "<thead><tr><th>Číslo</th><th>Název měsíce</th></tr></thead><tbody>";

          for ($i = 6; $i <= 12; $i++) {
              echo "<tr><td>$i</td><td>{$months[$i]}</td></tr>";
          }

          echo "</tbody></table>";
          ?>
        </div>
      </div>
    </div>
  </section>
</div>

<?php
include "templates/footer.php"; // obsahuje footer a zavírací tagy HTML
?>


