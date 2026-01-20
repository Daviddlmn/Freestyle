<?php require_once "../funciones/funciones.php";
iniciophp();
comprobarCookies();
?>

<body>
    <?php

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $id_video = $_POST["id_video"];
        $puntuacion = $_POST["puntuacion"];
        $id_usuario = $_SESSION["id"];

        $con = conectar();
        $query_verificar_video_propio = "SELECT id_usuario FROM video WHERE id_video = '$id_video'";
        $resultado_verificar_video_propio = $con->query($query_verificar_video_propio);
        $video = $resultado_verificar_video_propio->fetch_assoc();
        if ($video["id_usuario"] == $id_usuario) {
            echo "<script>alert('No puedes votar tu propio video.')</script>";
            echo "<script>location.href = '../index.php';</script>";
            exit;
        }

        $query_verificar_voto = "SELECT puntuacion FROM vota WHERE id_video = '$id_video' AND id_usuario = '$id_usuario'";
        $resultado_verificar_voto = $con->query($query_verificar_voto);
        if ($resultado_verificar_voto->num_rows > 0) {
            echo "<script>alert('Ya has votado por este video.')</script>";
            echo "<script>location.href = '../index.php';</script>";
            exit;
        }

        $query_insertar_voto = "INSERT INTO vota (id_video, id_usuario, puntuacion) VALUES ('$id_video', '$id_usuario', '$puntuacion')";
        if ($con->query($query_insertar_voto) === TRUE) {
            echo "<script>alert('Voto registrado con éxito')</script>";
            echo "<script>location.href = '../index.php';</script>";
        } else {
            echo "<script>alert(Error al registrar el voto)</script>";
            echo "<script>location.href = '../index.php';</script>";
        }

        $query_actualizar_puntuacion = "UPDATE participacion SET puntuacion = puntuacion + '$puntuacion' WHERE id_video = '$id_video'";
        if ($con->query($query_actualizar_puntuacion) !== TRUE) {
            echo "<script>alert('Error al actualizar la puntuación del video: ')</script>";
            echo "<script>location.href = '../index.php';</script>";
        }
        $con->close();
    }

    ?>
    <?php
    pinta_menu(verificarTipoUsuario());
    ?>
    <main>
        <section>
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-12 col-xl-6 col-md-5 mx-auto text-center">
                        <div class="card bg-dark text-white">
                            <div class="card-body">
                                <?php
                                if ($_SERVER["REQUEST_METHOD"] !== "POST") {
                                    $id_video = $_GET["id_video"];
                                    $con = conectar();
                                    $query_info_video = "SELECT * FROM video WHERE id_video = '$id_video'";
                                    $resultado_info_video = $con->query($query_info_video);
                                    $video = $resultado_info_video->fetch_assoc();
                                ?>
                                    <div class="video-container">
                                        <?php
                                        $video_id = extractYoutubeId($video["url"]);
                                        if ($video_id) {
                                            echo '<iframe width="100%" height="315" src="https://www.youtube.com/embed/' . $video_id . '" frameborder="0" allowfullscreen></iframe>';
                                        } else {
                                            echo 'No se pudo cargar el video.';
                                        }
                                        ?>
                                    </div>
                                    <h2 class="mt-4"><?php echo $video["titulo"]; ?></h2>
                                    <p>Fecha: <?php echo $video["fecha"]; ?></p>
                                    <?php
                                    $query_nombre_usuario = "SELECT nombre FROM usuarios WHERE id_usuario = '{$video["id_usuario"]}'";
                                    $resultado_nombre_usuario = $con->query($query_nombre_usuario);

                                    if ($resultado_nombre_usuario->num_rows > 0) {
                                        $nombre_usuario = $resultado_nombre_usuario->fetch_assoc()["nombre"];
                                    } else {
                                        $nombre_usuario = "Nombre de usuario no encontrado";
                                    }
                                    ?>

                                        <p class="card-text text-white usuario--enlace" style="font-size: 0.875rem; margin-top: 10px;">Subido por: <a class="usuario--enlace" href="./perfil-visitante.php?id=<?php echo $video["id_usuario"]; ?>"><?php echo $nombre_usuario; ?></a></p>
                                    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
                                        <input type="hidden" name="id_video" value="<?php echo $id_video; ?>">
                                        <div class="form-group">
                                            <label for="puntuacion">Puntuación:</label>
                                            <select class="form-control  mx-auto mt-4 select-votar" id="puntuacion" name="puntuacion">
                                                <option value="0">0</option>
                                                <option value="1">1</option>
                                                <option value="2">2</option>
                                                <option value="3">3</option>
                                                <option value="4">4</option>
                                            </select>
                                        </div>
                                        <button type="submit" class="btn btn-danger mt-5">Votar</button>
                                    </form>
                                <?php
                                }
                                ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

    </main>
    <?php pintar_footer(); ?>
    <script src="../js/main.js"></script>
</body>

</html>