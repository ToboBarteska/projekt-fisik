<?php
require_once "common.php";
$pageTitle = "Výběr článku";
include "templates/header.php"; // obsahuje <head>, navbar, sidebar
?>

<div class="content-wrapper">
  <section class="content">
    <div class="container-fluid">
      <div class="card">
        <div class="card-body">
          <h2>Výběr jazykové mutace a článku</h2>

          <form method="get" action="">
              <label for="jazyk">Zvolte jazyk:</label>
              <select name="jazyk" id="jazyk">
                  <option value="čeština">Čeština</option>
                  <option value="angličtina">Angličtina</option>
                  <option value="němčina">Němčina</option>
                  <option value="polština">Polština</option>
                  <option value="ruština">Ruština</option>
                  <option value="maďarština">Maďarština</option>
              </select>

              <br><br>

              <label for="clanek">Zvolte článek:</label>
              <select name="clanek" id="clanek">
                  <option value="1">Fuckupy v IT</option>
                  <option value="2">Domácí automatizace</option>
                  <option value="3">Umělá inteligence v domácnosti</option>
              </select>

              <br><br>

              <input type="submit" value="Zobrazit" class="btn btn-primary">
          </form>

          <?php
          // Po odeslání formuláře
          if (isset($_GET["jazyk"]) && isset($_GET["clanek"])) {
              $jazyk = htmlspecialchars($_GET["jazyk"]);
              $clanek = htmlspecialchars($_GET["clanek"]);

              echo "<h3>Výsledek:</h3>";
              echo "Zvolená jazyková mutace: <strong>$jazyk</strong><br>";
              echo "ID článku: <strong>$clanek</strong>";
          }
          ?>
        </div>
      </div>
    </div>
  </section>
</div>

<?php
include "templates/footer.php"; // obsahuje footer a zavírací tagy HTML
?>
