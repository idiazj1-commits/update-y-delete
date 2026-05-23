<?php

include("conexion.php");

$id = 1;

$nuevoNombre = "Irvin";
$nuevoApellido = "Diaz";
$nuevoAlias = "berto10";

$sql = "UPDATE USUARIO 
SET PRIMER_NOMBRE = :nombre,
PRIMER_APELLIDO = :apellido,
ALIAS = :alias
WHERE ID = :id";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    ':nombre' => $nuevoNombre,
    ':apellido' => $nuevoApellido,
    ':alias' => $nuevoAlias,
    ':id' => $id
]);

echo "Registro actualizado correctamente 🚀";

?>