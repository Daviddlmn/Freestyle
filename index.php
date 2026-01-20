<?php require_once "./funciones/funciones.php";
inicio();
?>

<body>
    <?php
    comprobarCookies();
    pinta_menu_index(verificarTipoUsuario());
    ?>
    <main>
        <?php echo sectionUnoMain(verificarTipoUsuario()); ?>
        <?php if (verificarTipoUsuario() == "F") :
            // Obtener el ID de usuario de la sesión
            $id_usuario = $_SESSION['id'];
            $con = conectar();
            $query_ultimos_videos = "SELECT video.*, (SELECT nombre FROM concurso WHERE concurso.id_concurso = video.concurso) AS nombre_concurso, participacion.puntuacion FROM video JOIN participacion ON video.id_video = participacion.id_video WHERE video.id_usuario = '$id_usuario' ORDER BY video.fecha DESC LIMIT 8";
            $resultado_ultimos_videos = $con->query($query_ultimos_videos);
            if ($resultado_ultimos_videos->num_rows > 0) :
        ?>

                <section class="ultimos-videos container mt-5">
                    <h2 class="text-center">Mis Últimos Videos Subidos</h2>
                    <div class="row">
                        <?php while ($video = $resultado_ultimos_videos->fetch_assoc()) : ?>
                            <div class="col-12 col-md-6 col-lg-5 mx-auto">
                                <div class="card mt-3">
                                    <div class="card-body text-center">
                                        <div class="video-container">
                                            <?php
                                            $video_id = extractYoutubeId($video['url']);
                                            if ($video_id) {
                                                echo '<iframe width="100%" height="315" src="https://www.youtube.com/embed/' . $video_id . '" frameborder="0" allowfullscreen></iframe>';
                                            } else {
                                                echo 'No se pudo cargar el video.';
                                            }
                                            ?>
                                        </div>
                                        <h5 class="card-title text-black" style="font-size: 1.25rem; margin-top: 10px;"><?php echo $video['titulo']; ?></h5>
                                        <?php if (!empty($video['nombre_concurso'])) : ?>
                                            <p class="card-text text-black" style="font-size: 1rem; font-style: italic;"><?php echo $video['nombre_concurso']; ?></p>
                                        <?php endif; ?>
                                        <p class="card-text text-black" style="font-size: 0.875rem; margin-top: 10px;"><?php echo date('d/m/Y', strtotime($video['fecha'])); ?></p>
                                        <p class="card-text text-black puntuacion"><?php echo $video['puntuacion']; ?></p>
                                        <a href="<?php echo $video['url']; ?>" class="btn btn-danger" target="_blank" style="margin-top: 20px;">Ver video en YouTube</a>
                                    </div>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    </div>
                </section>


            <?php else : ?>
                <section class="ultimos-videos container mt-5 text-center">
                    <h2>No hay videos subidos</h2>
                    <p>Para empezar a participar, elige una de las siguientes opciones:</p>
                    <a href="./php/concursos.php" class="btn btn-primary" style="margin: 10px;">Participa en Concursos</a>
                    <a href="./php/entrena.php" class="btn btn-secondary" style="margin: 10px;">Entrena</a>
                </section>
            <?php endif; ?>

        <?php endif;



        $con = conectar();
        $query_ultimos_videos_todos = "
                SELECT 
                    video.*, 
                    (SELECT nombre FROM concurso WHERE concurso.id_concurso = video.concurso) AS nombre_concurso, 
                    usuarios.usuario,
                    concurso.fecha_fin,
                    participacion.puntuacion AS puntuacion 
                FROM 
                    video 
                    JOIN usuarios ON video.id_usuario = usuarios.id_usuario 
                    JOIN participacion ON participacion.id_video = video.id_video
                    JOIN concurso ON concurso.id_concurso = participacion.id_concurso
                WHERE 
                    concurso.fecha_fin >= CURDATE()
                ORDER BY 
                    concurso.nombre, video.fecha DESC
                LIMIT 0,10;
                ";
        $resultado_ultimos_videos_todos = $con->query($query_ultimos_videos_todos);

        // Agrupar videos por concurso
        $videos_por_concurso = [];
        while ($video = $resultado_ultimos_videos_todos->fetch_assoc()) {
            $videos_por_concurso[$video['nombre_concurso']][] = $video;
        }
        ?>

        <section class="ultimos-videos-todos container mt-5">
            <h2 class="text-center">Últimos Videos Subidos por Todos los Freestylers</h2>
                <?php foreach ($videos_por_concurso as $concurso => $videos) : ?>
                    <div class="concurso-section ">
                        <h3 class="mt-5 text-center italic"><?php echo $concurso; ?></h3>
                        <div class="row">
                            <?php foreach ($videos as $video) : ?>
                                <div class="col-12 col-md-6 col-lg-4 mx-auto">
                                    <div class="card mt-3">
                                        <div class="card-body text-center card-concursante">
                                            <div class="video-container">
                                                <?php
                                                $video_id = extractYoutubeId($video['url']);
                                                if ($video_id) {
                                                    echo '<iframe width="100%" height="315" src="https://www.youtube.com/embed/' . $video_id . '" frameborder="0" allowfullscreen></iframe>';
                                                } else {
                                                    echo 'No se pudo cargar el video.';
                                                }
                                                ?>
                                            </div>
                                            <h5 class="card-title text-black" style="font-size: 1.25rem; margin-top: 10px;"><?php echo $video['titulo']; ?></h5>
                                            <?php if (!empty($video['nombre_concurso'])) : ?>
                                                <p class="card-text text-black" style="font-size: 1rem; font-style: italic;"><?php echo $video['nombre_concurso']; ?></p>
                                            <?php endif; ?>
                                            <p class="card-text text-black" style="font-size: 1rem; font-weight: 500;"><?php echo "Finaliza el " . fechaEspañol($video['fecha_fin']); ?></p>
                                            <p class="card-text text-black" style="font-size: 0.875rem; margin-top: 10px;"><?php echo "Subido el " . date('d/m/Y', strtotime($video['fecha'])); ?></p>
                                            <p class="card-text text-black puntuacion"><?php echo $video['puntuacion']; ?></p>
                                            <?php if (!isset($_SESSION["id"])) {
                                                $usuario = 0;
                                            } else {
                                                $usuario = $_SESSION["id"];
                                            }
                                            if ($usuario == $video["id_usuario"]) : ?>
                                            
                                                <p class="card-text text-black usuario--enlace" style="font-size: 1rem; margin-top: 10px;">Subido por:
                                                    <a class="usuario--enlace" href="./php/perfil.php"><?php echo $video['usuario']; ?></a>
                                                </p> 
                                                
                                            <?php else : ?>
                                                <p class="card-text text-black usuario--enlace" style="font-size: 1rem; margin-top: 10px;">Subido por: <a class="usuario--enlace" href="./php/perfil-visitante.php?id=<?php echo $video["id_usuario"]; ?>"><?php echo $video['usuario']; ?></a></p>
                                            <?php endif; ?>

                                            <div class="d-flex justify-content-around align-items-center">
                                                <?php
                                                $tipo_usuario = verificarTipoUsuario();
                                                if (!isset($_SESSION["id"])) {
                                                    $sesion_id = -1;
                                                } else {
                                                    $sesion_id = $_SESSION["id"];
                                                }
                                                if ($sesion_id == $video["id_usuario"]) :
                                                // El usuario subió el video, no mostrar botón de votar
                                                elseif ($tipo_usuario != "NR" && isset($_SESSION['id']) && ($_SESSION["id"] != $video["id_usuario"])) :
                                                    // Verificar si el usuario ha votado el video
                                                    $voto_query = "SELECT * FROM vota WHERE id_video='" . $video['id_video'] . "' AND id_usuario='" . $_SESSION['id'] . "'";
                                                    $voto_result = $con->query($voto_query);
                                                    if ($voto_result->num_rows > 0) : ?>
                                                        <button class="btn btn-success">Ya has votado!</button>
                                                    <?php else : ?>
                                                        <a href="./php/votar.php?id_video=<?php echo $video['id_video']; ?>&id_usuario=<?php echo $_SESSION['id']; ?>" class="btn btn-orange">Votar</a>
                                                    <?php endif; ?>
                                                <?php else : ?>
                                                    <a href="./php/registrar.php" class="btn btn-orange">Registrarse para votar</a>
                                                <?php endif; ?>
                                                <a href="<?php echo $video['url']; ?>" class="btn btn-danger" target="_blank">Ver video</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endforeach; ?>

        </section>





        <?php if (verificarTipoUsuario() != "NR") : ?>
            <section class="ultimos-freestylers">
                <h2 class="text-center ">Últimos Usuarios Registrados</h2>
                <div class="container mt-4">
                    <div class="row justify-content-center">
                        <div class="col-md-8">
                            <table class="table table-striped table-responsive" style="background-color: #ffffff; color: #000000;">
                                <thead class="thead-dark">
                                    <tr class="text-center">
                                        <th>Usuario</th>
                                        <th>Fecha de Registro</th>
                                        <th>Acción</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $con = conectar();
                                    $resultado_ultimos_freestylers = $con->query("SELECT DISTINCT usuario, id_usuario, fecha_registro FROM usuarios ORDER BY fecha_registro DESC LIMIT 5");

                                    if ($resultado_ultimos_freestylers->num_rows > 0) {
                                        while ($freestyler = $resultado_ultimos_freestylers->fetch_assoc()) {
                                    ?>
                                            <tr class="text-center">
                                                <td><?php echo $freestyler['usuario']; ?></td>
                                                <td><?php echo $freestyler['fecha_registro']; ?></td>
                                                <td><a href="./php/perfil-visitante.php?id=<?php echo $freestyler['id_usuario']; ?>" class="btn btn-orange">Ver perfil</a></td>
                                            </tr>
                                    <?php
                                        }
                                    } else {
                                        echo '<tr><td colspan="3">No hay freestylers registrados todavía.</td></tr>';
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </section>



        <?php endif; ?>


    </main>

    <?php modal_Index(); ?>

    <?php pintar_footer_index(); ?>

    <script src="./js/main.js"></script>




</body>

</html>