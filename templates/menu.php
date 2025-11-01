<?php
// Menu webu
$current = basename($_SERVER["PHP_SELF"]);

echo '<nav class="mt-2">
  <ul class="nav nav-pills nav-sidebar flex-column">
    <li class="nav-item">
      <a href="formular.php" class="nav-link ' . ($current === "formular.php" ? "active" : "") . '">
        <i class="nav-icon fas fa-edit"></i>
        <p>Formulář</p>
      </a>
    </li>
    <li class="nav-item">
      <a href="clanek.php" class="nav-link ' . ($current === "clanek.php" ? "active" : "") . '">
        <i class="nav-icon fas fa-newspaper"></i>
        <p>Článek</p>
      </a>
    </li>
    <li class="nav-item">
      <a href="celniRizeni.php" class="nav-link ' . ($current === "celniRizeni.php" ? "active" : "") . '">
        <i class="nav-icon fas fa-cubes"></i>
        <p>Celní řízení</p>
      </a>
    </li>
    <li class="nav-item">
      <a href="cyklus_tabulka.php" class="nav-link ' . ($current === "cyklus_tabulka.php" ? "active" : "") . '">
        <i class="nav-icon fas fa-table"></i>
        <p>Tabulka států</p>
      </a>
    </li>
    <li class="nav-item">
       <a href="pole_auta.php" class="nav-link ' . ($current === "pole_auta.php" ? "active" : "") . '">
          <i class="nav-icon fas fa-car"></i>
          <p>Auta – sklad</p>
       </a>
    <li class="nav-item">
       <a href="pole_mesic.php" class="nav-link ' . ($current === "pole_mesic.php" ? "active" : "") . '">
        <i class="nav-icon fas fa-calendar-alt"></i>
        <p>Měsíce</p>
      </a>
    </li>
    

</li>

  </ul>
</nav>';
?>
