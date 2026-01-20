<?php require_once "../funciones/funciones.php"; ?>
<?php

date_default_timezone_set('Europe/Madrid');

$anioActual = date('Y');
$next = $anioActual + 1;

$fechaInicio = "$next-01-01";
$fechaFin = "$next-12-31";

$nombreTemporada = "Temporada $next";

$con = conectar();

// crear temporada de forma automatica
$hoy = date('Y-m-d');
if ($hoy == "$anioActual-12-31") {
    $sql = "SELECT id_temporada FROM temporada WHERE YEAR(fecha_inicio) = $next";
    $result = $con->query($sql);

    if ($result->num_rows == 0) {
        $sql = "INSERT INTO temporada (fecha_inicio, fecha_fin, nombre) VALUES ('$fechaInicio', '$fechaFin', '$nombreTemporada')";

        if ($con->query($sql) === TRUE) {
            
            echo "Se ha creado una nueva temporada para el año $next.";
        } else {
            echo "Error: " . $sql . "<br>" . $con->error;
        }
    } else {
        echo "Ya existe una temporada para el año $next.";
    }
} 
?>



<?php
iniciophp();

comprobarCookies();

if (!isset($_SESSION['usuario']) || verificarTipoUsuario() != "A") {
    echo "<script> alert('No tienes permiso para acceder a esta página')</script>";
    header("refresh:0; url='../index.php'");
    exit();
}
?>

<body>
    <?php
    pinta_menu(verificarTipoUsuario());
    ?>
    <main>
        <section class="administrarConcursos">
            <div class="container">
                <div class="row mb-4">
                    <div class="col text-center ">
                        <h2 class="fs-1 mb-3">Administrar Concursos</h2>
                    </div>
                </div>
                <div class="row">
                    <div class="col">
                        <div class="table-responsive">
                            <table class="table table-dark table-striped table-bordered table-hover admin-table">
                                <thead>
                                    <tr class="text-center">
                                        <th class="text-white">Nombre</th>
                                        <th class="text-white">Creador</th>
                                        <th class="text-white">Temporada</th>
                                        <th class="text-white">Fecha Inicio</th>
                                        <th class="text-white">Fecha Fin</th>
                                        <th class="text-white">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $concursos = $con->query("SELECT concurso.id_concurso, concurso.nombre, usuarios.nombre AS creador_nombre, temporada.nombre AS temporada_nombre, concurso.fecha_inicio, concurso.fecha_fin 
                              FROM concurso
                              JOIN usuarios ON concurso.id_creador = usuarios.id_usuario
                              JOIN temporada ON concurso.id_temporada = temporada.id_temporada
                              ORDER BY concurso.fecha_inicio DESC");

                                    while ($fila_concurso = $concursos->fetch_assoc()) {
                                    ?>
                                        <tr class="text-center">
                                            <td><?php echo $fila_concurso['nombre']; ?></td>
                                            <td><?php echo $fila_concurso['creador_nombre']; ?></td>
                                            <td><?php echo $fila_concurso['temporada_nombre']; ?></td>
                                            <td><?php echo $fila_concurso['fecha_inicio']; ?></td>
                                            <td><?php echo $fila_concurso['fecha_fin']; ?></td>
                                            <td>
                                                <a href="./eliminar_concurso.php?id_concurso=<?php echo $fila_concurso['id_concurso']; ?>" class="btn btn-danger">Eliminar</a>
                                            </td>
                                        </tr>
                                    <?php
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>
            </div>
        </section>
        <section class="crearConcursos">
            <div class="container">
                <div class="row">
                    <div class="col-12 col-xl-6 col-md-8 mx-auto text-center ">
                        <a href="crear_concurso.php" class="btn btn-warning">Crear Concurso</a>
                    </div>
                </div>
            </div>
        </section>

    </main>
    <?php pintar_footer(); ?>
    <?php modal(); ?>
    <script src="../js/main.js"></script>
</body>

</html>
<?php $con->close(); ?>
