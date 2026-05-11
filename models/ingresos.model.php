<?php
require_once __DIR__ . '/../database/connection.php';

global $conn;

function getIngresosModel() {
  global $conn;

  try {
    $query = "SELECT * FROM ingresos";
    $stmt = $conn->query($query);
    return $stmt->fetchAll();
  } catch (PDOException $e) {
    return false;
  }
}

?>
