<?php
require_once "../funciones/funciones.php";
iniciophp();

// Verificar si el usuario es administrador
comprobarCookies();
if (!isset($_SESSION['usuario']) || verificarTipoUsuario() != "A") {
    echo "<script> alert('No tienes permiso para acceder a esta página')</script>";
    header("refresh:0; url='../index.php'");
    exit();
}
$id_video = $_GET['id_video'];

$con = conectar();
$sql= "SELECT * from vota where id_video = $id_video";
$resultado=$con->query($sql);
if ($resultado->num_rows>0){
    $sql2= "DELETE FROM vota WHERE id_video = $id_video";
    $resultado2=$con->query($sql2);
}else{
    echo "<script> alert('No hay nada en vota')</script>";
}
$sql3 = "DELETE FROM video WHERE id_video = $id_video";
$sql4 = "DELETE FROM participacion WHERE id_video = $id_video";
$con->query($sql3);
$con->query($sql4);

if ($con->query($sql3) === TRUE && $con->query($sql4) === TRUE) {
    echo "<script> alert('Participación eliminada con éxito')</script>";
} else {
    echo "<script> alert('Error al eliminar la participación: " . $con->error . "')</script>";
}

header("refresh:0; url='./adminUsuarios.php'");
$con->close();
?>
