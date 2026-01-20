<?php require_once "../funciones/funciones.php";
iniciophp();

comprobarCookies();
if (!isset($_SESSION['usuario']) || verificarTipoUsuario() != "A") {
    echo "<script> alert('No tienes permiso para acceder a esta página')</script>";
    header("refresh:0; url='../index.php'");
    exit();
}
$con = conectar();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'];
    $id_creador = $_SESSION['id']; 
    $id_temporada = $_POST['id_temporada'];
    $fecha_inicio = $_POST['fecha_inicio'];
    $fecha_fin = $_POST['fecha_fin'];

    $sql = "INSERT INTO concurso (nombre, id_creador, id_temporada, fecha_inicio, fecha_fin) VALUES ('$nombre', $id_creador, $id_temporada, '$fecha_inicio', '$fecha_fin')";

    if ($con->query($sql) === TRUE) {
        echo "<script> alert('Concurso creado con éxito')</script>";
        echo "<script>location.href='adminConcursos.php'</script>";
    } else {
        echo "<script> alert('Error al crear el concurso: " . $con->error . "')</script>";
    }
}
?>

<body>
    <?php
    pinta_menu(verificarTipoUsuario());
    ?>
    <main>
        <section class="crearConcurso">
            <div class="container">
                <div class="row">
                    <div class="col text-center p-5">
                        <h2 class="fs-2 mb-5">Crear Nuevo Concurso</h2>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12 col-xl-6 col-md-8 mx-auto">
                        <form method="POST" action="crear_concurso.php" class="text-white text-center">
                            <div class="form-group">
                                <label for="nombre">Nombre del Concurso</label>
                                <input type="text" class="form-control" id="nombre" name="nombre" required>
                            </div>
                            <div class="form-group">
                                <label for="id_temporada">Temporada</label>
                                <select class="form-control" id="id_temporada" name="id_temporada" required>
                                    <?php
                                    // Obtener nombres de temporadas desde la base de datos
                                    $con = conectar();
                                    $query = "SELECT id_temporada, nombre FROM temporada";
                                    $result = $con->query($query);

                                    // Iterar sobre los resultados y mostrar cada nombre de temporada como opción
                                    while ($row = $result->fetch_assoc()) {
                                        echo '<option value="' . $row['id_temporada'] . '">' . $row['nombre'] . '</option>';
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="fecha_inicio">Fecha de Inicio</label>
                                <input type="date" class="form-control" id="fecha_inicio" name="fecha_inicio" required>
                            </div>
                            <div class="form-group">
                                <label for="fecha_fin">Fecha de Fin</label>
                                <input type="date" class="form-control" id="fecha_fin" name="fecha_fin" required>
                            </div>
                            <div class="col-12 text-center mt-4">
                                <button onclick="window.history.back()" class="btn btn-secondary">Volver Atrás</button>
                                <button type="submit" class="btn btn-warning ">Crear Concurso</button>
                            </div>
                        </form>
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