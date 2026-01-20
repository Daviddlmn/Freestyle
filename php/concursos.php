<?php require_once "../funciones/funciones.php";
iniciophp();
?>

<body>
    <?php
    comprobarCookies();
    pinta_menu(verificarTipoUsuario());
    ?>
    <main class="container py-5">
        <section class="temporadas text-center">
            <h2 class="mb-4 display-4">Temporadas de Concursos</h2>
            <div class="row">
                <?php
                $con = conectar();
                if ($con->connect_error) {
                    die("Error de conexión: " . $con->connect_error);
                }
                $año_actual = date("Y");
                $query_temporadas = "SELECT * FROM temporada WHERE YEAR(fecha_inicio) = $año_actual ORDER BY fecha_inicio DESC";
                $resultado_temporadas = $con->query($query_temporadas);
                if ($resultado_temporadas->num_rows > 0) {
                    while ($temporada = $resultado_temporadas->fetch_assoc()) {
                ?>
                        <div class="col-md-12 col-lg-6 mb-4 mx-auto">
                            <div class="card h-100 bg-light shadow">
                                <div class="card-body">
                                    <h5 class="card-title text-black pb-4 fs-1"><?php echo $temporada['nombre']; ?></h5>
                                    <h6 class="card-subtitle mb-3 text-muted">Concursos:</h6>
                                    <ul class="list-group list-group-flush">
                                        <?php
                                        $query_concursos = "SELECT concurso.id_creador,concurso.fecha_inicio,concurso.fecha_fin,concurso.id_gana,usuarios.nombre  as nombre_usuario, concurso.nombre as nombre_concurso, concurso.id_concurso as id_con FROM concurso,usuarios WHERE usuarios.id_usuario=concurso.id_creador and id_temporada = " . $temporada['id_temporada'] . "  ORDER BY fecha_fin desc";
                                        var_dump ($temporada['id_temporada']);
                                        $resultado_concursos = $con->query($query_concursos);
                                        if ($resultado_concursos->num_rows > 0) {
                                            while ($concurso = $resultado_concursos->fetch_assoc()) {
                                                $estado_clase = ($concurso['fecha_fin'] < date('Y-m-d')) ? 'text-success' : 'text-info';
                                        ?>
                                                <li class="list-group-item">
                                                    <h6 class="mb-1"><?php echo $concurso['nombre_concurso']; ?></h6>
                                                    <p class="card-text small">Inicio: <?php echo fechaEspañol($concurso['fecha_inicio']); ?></p>
                                                    <p class="card-text small">Fin: <?php echo fechaEspañol($concurso['fecha_fin']); ?></p>
                                                    <?php
                                                    if ($concurso['fecha_fin'] < date('Y-m-d')) {
                                                        $query_ganador = "SELECT MAX(puntuacion) AS mejor_puntuacion, usuarios.nombre as nombreUsuario  FROM participacion,usuarios WHERE participacion.id_usuario=usuarios.id_usuario and id_concurso = " . $concurso['id_con'] . " order by mejor_puntuacion asc limit 1";
                                                        $resultado_ganador = $con->query($query_ganador);
                                                        if ($resultado_ganador->num_rows > 0) {
                                                            $ganador = $resultado_ganador->fetch_assoc();

                                                            if ($ganador['nombreUsuario'] > 0) {
                                                                echo "<p class='card-text small text-success'>Ganador: " . $ganador['nombreUsuario'] . "</p>";
                                                            }else{
                                                                echo "<p class='card-text small btn btn-danger '>Finalizó sin participantes</p>";
                                                            }
                                                        } else {
                                                            echo "<p class='card-text small text-danger'>Sin ganador</p>";
                                                        }
                                                    } else {
                                                        echo "<p class='card-text small fs-5 " . $estado_clase . "'>En curso</p>";
                                                        $id_usuario = $_SESSION["id"];
                                                        $participa = $con->query("SELECT * FROM video WHERE video.id_usuario=$id_usuario AND video.concurso={$concurso['id_con']}");
                                                        if ($participa->num_rows > 0) {
                                                            echo "<a href='#' class='btn btn-success btn-sm disabled'>Ya has participado</a>";
                                                        } else {
                                                            echo "<a href='participar.php?id_concurso={$concurso['id_con']}' class='btn btn-primary btn-sm'>Participar</a>";
                                                        }
                                                    }
                                                    ?>
                                                </li>
                                        <?php
                                            }
                                        } else {
                                            echo "<li class='list-group-item'>No hay concursos disponibles para esta temporada.</li>";
                                        }
                                        ?>
                                    </ul>
                                </div>
                            </div>
                        </div>
                <?php
                    }
                } else {
                    echo "<p>No hay temporadas disponibles.</p>";
                }
                $con->close();
                ?>
            </div>
        </section>
    </main>
    <?php pintar_footer(); ?>
    <script src="../js/main.js"></script>
</body>

</html>