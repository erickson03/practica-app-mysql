<?php

$host = "db";
$usuario = "root";
$contrasena = "123456";
$baseDatos = "practica";

$conn = new mysqli($host, $usuario, $contrasena, $baseDatos);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

echo "<h1>Hola Mundo</h1>";
echo "<p>Conexión exitosa a MySQL.</p>";

$conn->close();

?>