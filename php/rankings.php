<?php require_once "../funciones/funciones.php";
iniciophp();
?>

<body>
    <?php
    comprobarCookies();
    pinta_menu(verificarTipoUsuario());

    if (!isset($_SESSION['usuario'])) {
        echo "<script> alert('No estás registrado')</script>";
        header("refresh:0; url='../index.php'");
        exit();
    }
    ?>

    <main>
        <?php if (verificarTipoUsuario() != "NR") : ?>
            <section class="puntuacionesTop ">
                <div class="container">
                    <h2 class="text-center fs-1">Concursos Activos</h2>
                    <?php
                    $con = conectar();
                    $fecha_actual = fecha_actual();
                    $id_concursos = $con->query("SELECT id_concurso, nombre, fecha_fin FROM concurso WHERE fecha_fin >= '$fecha_actual' AND fecha_inicio <= '$fecha_actual'");

                    while ($fila_concurso = $id_concursos->fetch_assoc()) {
                        $hay_concursantes_activos = false;
                    ?>
                    
                        <div class="row">
                            <div class="col text-center p-5">
                                <h3 class="fs-5"><?php echo $fila_concurso['nombre']; ?></h3>
                                <span class="fs-5">Hasta el <b class="italic"><?php echo fechaEspañol($fila_concurso["fecha_fin"]); ?></b></span>
                            </div>
                        </div>
                        <div class="row">
                            <?php
                            $datos = $con->query("SELECT usuarios.nombre, participacion.id_usuario, usuarios.usuario, usuarios.foto, participacion.puntuacion, participacion.id_video, video.url
                            FROM usuarios, participacion, concurso, video
                            WHERE usuarios.id_usuario = participacion.id_usuario
                            AND video.id_video=participacion.id_video
                            AND concurso.id_concurso = participacion.id_concurso
                            AND participacion.id_concurso = {$fila_concurso['id_concurso']}
                            ORDER BY participacion.puntuacion DESC
                            ");

                            while ($fila_freestyler = $datos->fetch_assoc()) {
                                $hay_concursantes_activos = true;
                            ?>
                                <div class="col-sm-10 col-md-6 col-lg-4 col-xl-4 mb-2 mx-auto">
                                    <div class="card text-center h-100 card-concursante">

                                        <img src="../usuarios/<?php echo $fila_freestyler['foto']; ?>" class="card-img-top" alt="Foto de <?php echo $fila_freestyler['nombre']; ?>">
                                        <div class="card-body text-black card-concursante">
                                            <h5 class="card-title"><?php echo $fila_freestyler['nombre']; ?></h5>
                                            <p class="card-text puntuacion"><?php echo $fila_freestyler['puntuacion']; ?></p>
                                            <div class="botones d-flex justify-content-between">

                                                <a href="<?php echo $fila_freestyler['url']; ?>" class="btn btn-secondary mt-3" target="_blank">Ver video</a>
                                                <?php
                                                $tipo_usuario = verificarTipoUsuario();
                                                if (!isset($_SESSION["id"])) {
                                                    $sesion_id = -1;
                                                } else {
                                                    $sesion_id = $_SESSION["id"];
                                                }
                                                if ($sesion_id != $fila_freestyler["id_usuario"]) :
                                                    if ($tipo_usuario != "NR" && isset($_SESSION['id']) && ($_SESSION["id"] != $fila_freestyler["id_usuario"])) :
                                                        $voto_query = "SELECT * FROM vota WHERE id_video='" . $fila_freestyler['id_video'] . "' AND id_usuario='" . $_SESSION['id'] . "'";
                                                        $voto_result = $con->query($voto_query);
                                                        if ($voto_result->num_rows > 0) : ?>
                                                            <button class="btn btn-success mt-3">Ya has votado!</button>
                                                        <?php else : ?>
                                                            <a href="./votar.php?id_video=<?php echo $fila_freestyler['id_video']; ?>&id_usuario=<?php echo $_SESSION['id']; ?>" class="btn btn-danger mt-3">Votar</a>
                                                        <?php endif; ?>
                                                    <?php endif; ?>
                                                <?php endif; ?>
                                                <a href="./perfil-visitante.php?id=<?php echo $fila_freestyler["id_usuario"]; ?>" class="btn btn-warning mt-3">Ver perfil</a>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            <?php
                            }

                            if (!$hay_concursantes_activos) {
                            ?>
                                <div class="col-12 col-lg-6 mx-auto">
                                    <div class="card">
                                        <h5 class="text-center p-3 text-black">No hay ningún concursante activo</h5>
                                    </div>
                                </div>
                            <?php
                            }
                            ?>
                        </div>
                    <?php
                    }
                    $con->close();
                    ?>
                </div>
            </section>
        <?php endif; ?>
    </main>

    <?php pintar_footer(); ?>
    <?php modal(); ?>
    <script src="../js/main.js"></script>
</body>

</html>