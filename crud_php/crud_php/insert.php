<?php

include("conexion.php");

$nombre = "Carlos";
$apellido = "Ramirez";
$alias = "carlos123";

$sql = "INSERT INTO USUARIO(PRIMER_NOMBRE, PRIMER_APELLIDO, ALIAS)
VALUES(:nombre, :apellido, :alias)";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    ':nombre' => $nombre,
    ':apellido' => $apellido,
    ':alias' => $alias
]);

echo "Registro insertado correctamente 😎";

?>