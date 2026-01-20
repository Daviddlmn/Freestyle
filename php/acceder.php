<?php
if (isset($_POST["enviar"])) {

    require_once "../funciones/funciones.php";
    $user = $_POST["usuario"];
    // $contra = md5(md5($_POST["contra"]));
    $contra = $_POST["contra"];
    $con = conectar();
    $preparada = $con->prepare("select id_usuario,nombre,usuario,tipo from usuarios where usuario=? and pass=?");
    $preparada->bind_param("ss", $user, $contra);
    $preparada->bind_result($id, $nombre, $usuario, $tipo);
    $preparada->execute();
    $preparada->store_result();
    if ($preparada->num_rows > 0) {
        $preparada->fetch();
        sesion($id, $nombre, $tipo, $usuario);
        echo "<script> alert('$nombre ha iniciado sesión')</script>";
        header("refresh:0; url='../index.php'");
    } else {
        echo "<script> alert('Credenciales incorrectas')</script>"; 
        header("refresh:0; url='../index.php'");
    }
    // if (isset($_SESSION["usuario"]) && $_SESSION["id"] == 0) {
    //     echo '<meta http-equiv="refresh" content="0;url=../index.php">';
    // } elseif (isset($_SESSION["usuario"]) && $_SESSION["id"] > 0) {
    //     echo '<meta http-equiv="refresh" content="0;url=./misinmuebles.php">';
    // }
}
