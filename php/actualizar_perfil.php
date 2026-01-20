<?php 
require_once "../funciones/funciones.php";
iniciophp();
?>

<body>
    <?php
    comprobarCookies();
    pinta_menu(verificarTipoUsuario());
    ?>
    <main>
        <section class="actualizar">
            <?php
            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                if (!isset($_SESSION['usuario'])) {
                    echo "<script> alert('No estás registrado')</script>";
                    header("refresh:0; url='../index.php'");
                    exit;
                }
                $id_usuario = $_SESSION['id'];
                $nombre = $_POST['nombre'];
                $usuario = $_POST['usuario'];
                $contrasena = $_POST['contrasena'];

                $con = conectar();
                
                if ($_FILES['foto']['error'] === UPLOAD_ERR_OK) {
                    $nombre_archivo = $_FILES['foto']['name'];
                    $ruta_archivo_temporal = $_FILES['foto']['tmp_name'];
                    $extension = pathinfo($nombre_archivo, PATHINFO_EXTENSION);
                    $nuevo_nombre_archivo = uniqid() . ".$extension";
                    $ruta_destino = "../usuarios/" . $nuevo_nombre_archivo;

                    if (move_uploaded_file($ruta_archivo_temporal, $ruta_destino)) {
                        $query_actualizar_foto = "UPDATE usuarios SET foto = '$nuevo_nombre_archivo' WHERE id_usuario = '$id_usuario'";
                        $resultado_actualizar_foto = $con->query($query_actualizar_foto);
                        if (!$resultado_actualizar_foto) {
                            die("Error al actualizar la foto de perfil: " . $con->error);
                        }
                    } else {
                        echo "Error al subir la foto de perfil.";
                    }
                }

                $query_actualizar_perfil = "UPDATE usuarios SET nombre = '$nombre', usuario = '$usuario'";
                if (!empty($contrasena)) {
                    $query_actualizar_perfil .= ", pass = '$contrasena'";
                }
                $query_actualizar_perfil .= " WHERE id_usuario = '$id_usuario'";
                $resultado_actualizar_perfil = $con->query($query_actualizar_perfil);
                if (!$resultado_actualizar_perfil) {
                    die("Error al actualizar el perfil: " . $con->error);
                }

                echo "<script>alert('Perfil actualizado correctamente.');</script>";
                header("refresh:0; url='perfil.php'");
            } else {
                header("Location: perfil.php");
                exit;
            }
            ?>
        </section>
    </main>
    <?php pintar_footer(); ?>
    <script src="../js/main.js"></script>
</body>
</html>
