<?php
require_once "../funciones/funciones.php";
iniciophp();
?>

<body>
    <?php
    comprobarCookies();
    pinta_menu(verificarTipoUsuario());

    if (!isset($_SESSION['usuario'])) {
        echo "<script> alert('No estás registrado')</script>";
        header("refresh:0; url='../index.php'");
        exit;
    }

    $id_concurso = $_GET['id_concurso'];

    $con = conectar();

    $query_nombre_concurso = "SELECT nombre FROM concurso WHERE id_concurso='$id_concurso'";
    $resultado_nombre_concurso = $con->query($query_nombre_concurso);
    $nombre_concurso = '';
    if ($resultado_nombre_concurso->num_rows > 0) {
        $row = $resultado_nombre_concurso->fetch_assoc();
        $nombre_concurso = $row['nombre'];
    }

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $titulo = $_POST['titulo'];
        $fecha = date('Y-m-d');
        $url = $_POST['url'];
        $id_usuario = $_SESSION['id'];

        if (!filter_var($url, FILTER_VALIDATE_URL)) {
            echo "<script>alert('La URL proporcionada no es válida');</script>";
            echo "<script>location.href='./participar.php?id_concurso=$id_concurso'</script>";
            exit;
        }

        $con->begin_transaction();

        try {
            $query_video = "INSERT INTO video (titulo, fecha, url, id_usuario, concurso) VALUES ('$titulo', '$fecha', '$url', '$id_usuario', '$id_concurso')";
            if ($con->query($query_video) === TRUE) {
                $id_video = $con->insert_id;

                $query_participacion = "INSERT INTO participacion (fecha, puntuacion, id_video, id_concurso, id_usuario) VALUES ('$fecha', 0, '$id_video', '$id_concurso', '$id_usuario')";
                if ($con->query($query_participacion) === TRUE) {
                    $con->commit();
                    echo "<script>alert('Video subido correctamente!');</script>";
                    echo "<script>location.href='./concursos.php'</script>";
                    exit;
                } else {
                    throw new Exception("Error al subir la participación: " . $con->error);
                }
            } else {
                throw new Exception("Error al subir el video: " . $con->error);
            }
        } catch (Exception $e) {
            $con->rollback();
            echo "<script>alert('" . $e->getMessage() . "');</script>";
        }
    }

    $con->close();
    ?>
    <main>
        <div class="container mt-5">
            <div class="row justify-content-center">
                <div class="col-md-6 mb-5 text-center">
                    <h2 class="mb-4">Subir Video a <i><?php echo $nombre_concurso; ?></i></h2>
                    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>?id_concurso=<?php echo $id_concurso; ?>" method="post">
                        <div class="form-group">
                            <label for="titulo">Título:</label>
                            <input type="text" class="form-control" id="titulo" name="titulo" required>
                        </div>
                        <div class="form-group">
                            <label for="fecha">Fecha:</label>
                            <input type="text" class="form-control" id="fecha" name="fecha" value="<?php echo date('Y-m-d'); ?>" readonly>
                        </div>
                        <div class="form-group">
                            <label for="url">URL del Video:</label>
                            <input type="text" class="form-control" id="url" name="url" required>
                        </div>
                        <button type="submit" class="btn btn-primary mx-auto d-flex mt-5">Subir Video</button>
                    </form>
                </div>
            </div>
        </div>
    </main>
    <?php pintar_footer(); ?>
    <script src="../js/main.js"></script>
</body>

</html>