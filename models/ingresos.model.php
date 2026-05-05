<?php
require_once __DIR__ . '/../database/connection.php';

global $conn;

function getIngresosModel() {
  global $conn;
  
  $query = "SELECT * FROM ingresos";
  $result = $conn->query($query);
  
  if (!$result) {
    return false;
  }
  
  $ingresos = [];
  while ($row = $result->fetch_assoc()) {
    $ingresos[] = $row;
  }
  
  return $ingresos;
}

?>
