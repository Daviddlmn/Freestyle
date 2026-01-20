<?php
require_once "../funciones/funciones.php";
iniciophp();

$errors = array();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST["nombre"];
    $descripcion = $_POST["descripcion"];
    $usuario = $_POST["usuario"];
    $pass = $_POST["pass"];
    $foto = $_POST["foto"];
    $tipo = $_POST["tipo"];
    $id_post = $_POST["id_post"];

    validarLongitud($usuario, 4, 20, "Nombre de usuario");
    validarLongitud($_POST["pass"], 4, PHP_INT_MAX, "Contraseña");

    if (empty($errors)) {
        $con = conectar();
        $query_verificar_usuario = "SELECT * FROM usuarios WHERE usuario = '$usuario'";
        $resultado_verificar_usuario = $con->query($query_verificar_usuario);
        if ($resultado_verificar_usuario->num_rows > 0) {
            $errors[] = "El usuario ya existe. Por favor, elija otro nombre de usuario.";
        } else {
            $query_insertar_usuario = "INSERT INTO usuarios (nombre, descripcion, usuario, pass, foto, tipo, id_post) VALUES ('$nombre', '$descripcion', '$usuario', '$pass', '$foto', '$tipo', '$id_post')";
            if ($con->query($query_insertar_usuario) === TRUE) {
                header("Location: registro_exitoso.php");
                exit();
            } else {
                $errors[] = "Error al registrar el usuario: " . $con->error;
            }
        }
        $con->close();
    }
}
?>

<body>
    <?php
    comprobarCookies();
    pinta_menu(verificarTipoUsuario());
    ?>
    <main class="container py-5">
        <section class="registrar-form text-center">
            <h2 class="mb-4 display-4">Registro de Usuario</h2>
            <div class="row justify-content-center">
                <div class="col-md-6">
                    <form action="procesar_registro.php" method="POST" enctype="multipart/form-data">
                        <div class="form-group">
                            <label for="nombre">Nombre</label>
                            <input type="text" class="form-control" id="nombre" name="nombre" required>
                        </div>
                        <div class="form-group">
                            <label for="usuario">Nombre de Usuario (entre 4 y 20 caracteres)</label>
                            <input type="text" class="form-control" id="usuario" name="usuario" minlength="4" maxlength="20" required>
                        </div>
                        <div class="form-group">
                            <label for="contrasena">Contraseña (mínimo 4 caracteres)</label>
                            <input type="password" class="form-control" id="contrasena" name="contrasena" minlength="4" required>
                        </div>
                        <div class="form-group">
                            <label for="descripcion">Descripción</label>
                            <input type="text" class="form-control" id="descripcion" name="descripcion" required>
                        </div>
                        <div class="form-group w-30 mx-auto">
                            <label for="tipo">Tipo de Usuario</label>
                            <select class="form-control text-center" id="tipo" name="tipo" required>
                                <option value="R">Registrado</option>
                                <option value="F">Freestyler</option>
                            </select>
                        </div>
                        <div class="form-group mt-3 mb-3">
                            <label for="foto">Foto de Perfil</label>
                            <input type="file" class="form-control-file" id="foto" name="foto" required>
                        </div>
                        <button type="submit" class="btn btn-primary">Registrarse</button>
                    </form>
                    <?php
                    if (!empty($errors)) {
                        echo "<div class='alert alert-danger mt-3'>";
                        foreach ($errors as $error) {
                            echo "<p>$error</p>";
                        }
                        echo "</div>";
                    }
                    ?>
                </div>
            </div>
        </section>
    </main>
    <?php pintar_footer(); ?>
    <script src="../js/main.js"></script>
</body>

</html>
