<?php
require_once "../funciones/funciones.php";
iniciophp();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'];
    $usuario = $_POST['usuario'];
    $contrasena = $_POST['contrasena'];
    $descripcion = $_POST['descripcion'];
    $tipo = $_POST['tipo'];

    // Validación del nombre de usuario y la contraseña
    if (strlen($usuario) < 4 || strlen($usuario) > 20) {
        echo "El nombre de usuario debe tener entre 4 y 20 caracteres.";
        exit;
    }
    if (strlen($contrasena) < 4) {
        echo "La contraseña debe tener al menos 4 caracteres.";
        exit;
    }

    $con = conectar();

    // Procesar la subida de la foto
    if ($_FILES['foto']['error'] === UPLOAD_ERR_OK) {
        $nombre_archivo = $_FILES['foto']['name'];
        $ruta_archivo_temporal = $_FILES['foto']['tmp_name'];
        $extension = pathinfo($nombre_archivo, PATHINFO_EXTENSION);
        $nuevo_nombre_archivo = uniqid() . ".$extension";
        $ruta_destino = "../usuarios/" . $nuevo_nombre_archivo;

        if (move_uploaded_file($ruta_archivo_temporal, $ruta_destino)) {
            // Insertar el nuevo usuario en la base de datos
            $query_insertar_usuario = "INSERT INTO usuarios (nombre, descripcion, usuario, pass, foto, tipo) VALUES ('$nombre', '$descripcion', '$usuario', '$contrasena', '$nuevo_nombre_archivo', '$tipo')";
            if ($con->query($query_insertar_usuario) === TRUE) {
                echo "<script>alert('Registro exitoso. Redirigiendo...')</script>";
                echo "<script>location.href='../index.php'</script>";
            } else {
                echo "Error al registrar el usuario: " . $con->error;
            }
        } else {
            echo "Error al subir la foto de perfil.";
        }
    } else {
        echo "Error al subir la foto de perfil.";
    }

    $con->close();
} else {
    echo "Método no permitido.";
}
?>
