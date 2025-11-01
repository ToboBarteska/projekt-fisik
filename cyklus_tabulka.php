<?php
/*
 * cyklus
 * 1. Vytvořte tabulku, která bude obsahovat tři sloupce a n řádků. Obsah tabulky bude tvořen obsahem pole $city. Obsah každé buňky bude ve tvaru Pořadové číslo. Stát - Hlavní město
 * Příklad výstupu:
 * | Stát - hlavní město | Stát - hlavní město 		| Stát - hlavní město  |
 * |1. Italy - Rome 	 |2. Luxembourg - Luxembourg    |3. Belgium - Brussels |
 *
 * 2. Tabulku setřiďte vzestupně dle názvu státu (A-Z)
 *
 */


require_once "common.php";
$pageTitle = "Seznam států a hlavních měst";
include "templates/header.php"; // obsahuje <head>, navbar, sidebar
?>

<div class="content-wrapper">
  <section class="content">
    <div class="container-fluid">
      <div class="card">
        <div class="card-body">
          <h2>Tabulka států a hlavních měst</h2>

          <?php
          // ===============================
          // 1️⃣ Data států a hlavních měst
          // ===============================
          $city = array(
              "Italy"=>"Rome",
              "Luxembourg"=>"Luxembourg",
              "Belgium"=> "Brussels",
              "Denmark"=>"Copenhagen",
              "Finland"=>"Helsinki",
              "France" => "Paris",
              "Slovakia"=>"Bratislava",
              "Slovenia"=>"Ljubljana",
              "Germany" => "Berlin",
              "Greece" => "Athens",
              "Ireland"=>"Dublin",
              "Netherlands"=>"Amsterdam",
              "Portugal"=>"Lisbon",
              "Spain"=>"Madrid",
              "Sweden"=>"Stockholm",
              "United Kingdom"=>"London",
              "Cyprus"=>"Nicosia",
              "Lithuania"=>"Vilnius",
              "Czech Republic"=>"Prague",
              "Estonia"=>"Tallin",
              "Hungary"=>"Budapest",
              "Latvia"=>"Riga",
              "Malta"=>"Valetta",
              "Austria" => "Vienna",
              "Poland"=>"Warsaw"
          );

          // 2️⃣ Seřazení dle názvu státu (A–Z)
          ksort($city);

          // 3️⃣ Převod na indexované pole
          $countries = array_keys($city);
          $capitals = array_values($city);

          echo "<table class='table table-bordered table-striped'>";
          echo "<thead><tr><th>Stát - hlavní město</th><th>Stát - hlavní město</th><th>Stát - hlavní město</th></tr></thead>";
          echo "<tbody>";

          $counter = 1;
          $total = count($city);

          // 4️⃣ Tvorba tabulky (3 sloupce na řádek)
          for ($i = 0; $i < $total; $i += 3) {
              echo "<tr>";
              for ($j = 0; $j < 3; $j++) {
                  if (isset($countries[$i + $j])) {
                      echo "<td>{$counter}. {$countries[$i + $j]} - {$capitals[$i + $j]}</td>";
                      $counter++;
                  } else {
                      echo "<td></td>"; // prázdná buňka, pokud nevychází na 3
                  }
              }
              echo "</tr>";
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


//reseni

?>
