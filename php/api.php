<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "freestyle";

$conectar = new mysqli($servername, $username, $password, $dbname);


$sql = "SELECT id_base, nombre, url FROM base";
$result = $conectar->query($sql);

$bases = array();
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $row['url'] = 'http://localhost/Freestyle/bases/' . basename($row['url']). '.mp3';
        $bases[] = $row;
    }
}

header('Content-Type: application/json');
echo json_encode($bases);

// Cerrar la conexión
$conectar->close();
?>