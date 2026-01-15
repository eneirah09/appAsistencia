<?php
$conn = new mysqli('localhost', 'root', '', 'bd_asistencia');

if ($conn->connect_error) {
	die("FALLO LA CONEXION: " . $conn->connect_error);
}
