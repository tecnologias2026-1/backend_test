<?php
require_once __DIR__ . '/../models/ingresos.model.php';

function getAllIngresos() {
  $ingresos = getIngresosModel();
  echo json_encode($ingresos);
}

?>
