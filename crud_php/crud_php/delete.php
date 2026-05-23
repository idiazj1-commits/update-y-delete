<?php

include("conexion.php");

$id = 1;

$sql = "DELETE FROM USUARIO WHERE ID = :id";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    ':id' => $id
]);

echo "Registro eliminado correctamente 🗑️";

?>