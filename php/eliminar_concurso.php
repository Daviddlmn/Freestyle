<?php
require_once "../funciones/funciones.php";
iniciophp();
comprobarCookies();

if (!isset($_SESSION['usuario']) || verificarTipoUsuario() != "A") {
    echo "<script> alert('No tienes permiso para acceder a esta página')</script>";
    header("refresh:0; url='../index.php'");
    exit();
}

$id_concurso = $_GET['id_concurso'];

$con = conectar();
$sql = "DELETE FROM concurso WHERE id_concurso = $id_concurso";

if ($con->query($sql) === TRUE) {
    echo "<script> alert('Concurso eliminado con éxito')</script>";
} else {
    echo "<script> alert('Error al eliminar el concurso: " . $con->error . "')</script>";
}

header("refresh:0; url='./adminConcursos.php'");

$con->close();
