<?php
require_once "../funciones/funciones.php";
iniciophp();

// Verificar si el usuario es administrador
if (!isset($_SESSION['usuario']) || verificarTipoUsuario() != "administrador") {
    echo "<script> alert('No tienes permiso para acceder a esta página')</script>";
    header("refresh:0; url='../index.php'");
    exit();
}

$id_usuario = $_GET['id_usuario'];

$con = conectar();
$sql = "DELETE FROM usuarios WHERE id_usuario = $id_usuario";

if ($con->query($sql) === TRUE) {
    echo "<script> alert('Usuario eliminado con éxito')</script>";
} else {
    echo "<script> alert('Error al eliminar el usuario: " . $con->error . "')</script>";
}

header("refresh:0; url='./administrar_usuarios.php'");
$con->close();
?>
