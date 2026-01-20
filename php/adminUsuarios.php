<?php require_once "../funciones/funciones.php";
iniciophp();

?>

<body>
    <?php
    comprobarCookies();
    pinta_menu(verificarTipoUsuario());
    if (!isset($_SESSION['usuario']) || verificarTipoUsuario() != "A") {
        echo "<script> alert('No tienes permiso para acceder a esta página')</script>";
        header("refresh:0; url='../index.php'");
        exit();
    }
    ?>
    <main>
        <section class="administrarUsuarios">
            <div class="container">
                <div class="row mb-4"">
                    <div class="col text-center ">
                        <h2 class="fs-1 mb-3 text-white">Administrar Usuarios</h2>
                    </div>
                </div>
                <div class="row">
                    <div class="col">
                        <div class="table-responsive">
                            <table class="table table-dark table-striped table-bordered table-hover admin-table">
                                
                                <thead>
                                    <tr class="text-center">
                                        <th class="text-white">Nombre</th>
                                        <th class="text-white">Usuario</th>
                                        <th class="text-white">Tipo de Usuario</th>
                                        <th class="text-white">Fecha de Registro</th>
                                        <th class="text-white">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $con = conectar();
                                    $usuarios = $con->query("SELECT id_usuario, nombre, usuario, tipo, fecha_registro FROM usuarios where id_usuario <> 0 ORDER BY fecha_registro DESC");

                                    while ($fila_usuario = $usuarios->fetch_assoc()) {
                                    ?>
                                        <tr class="text-center">
                                            <td><?php echo $fila_usuario['nombre']; ?></td>
                                            <td class="italic"><?php echo $fila_usuario['usuario']; ?></td>
                                            <td><?php echo obtenerTipoUsuarioCompleto($fila_usuario['tipo']); ?></td>
                                            <td><?php echo $fila_usuario['fecha_registro']; ?></td>
                                            <td>
                                                <a href="./eliminar_usuario.php?id_usuario=<?php echo $fila_usuario['id_usuario']; ?>" class="btn btn-danger">Eliminar Usuario</a>
                                            </td>
                                        </tr>
                                    <?php
                                    }

                                    $con->close();
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section class="administrarParticipaciones">
            <div class="container">
                <div class="row mb-4">
                    <div class="col text-center">
                        <h2 class="fs-1 mb-3 text-white">Administrar Participaciones</h2>
                    </div>
                </div>
                <div class="row">
                    <div class="col">
                        <div class="table-responsive">
                            <div class="table-responsive">
                                <table class="table table-dark table-striped table-bordered table-hover admin-table">
                                    <thead>
                                        <tr class="text-center">
                                            <th class="text-white">Usuario</th>
                                            <th class="text-white">Concurso</th>
                                            <th class="text-white">Puntuación</th>
                                            <th class="text-white">Fecha</th>
                                            <th class="text-white">Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $con = conectar();
                                        $participaciones = $con->query("SELECT participacion.id_participacion, usuarios.nombre AS usuario_nombre, concurso.nombre AS concurso_nombre, participacion.puntuacion,participacion.id_video, participacion.fecha
                                        FROM participacion, usuarios, concurso
                                        WHERE participacion.id_usuario = usuarios.id_usuario
                                        AND participacion.id_concurso = concurso.id_concurso
                                        ORDER BY participacion.fecha DESC;");

                                        while ($fila_participacion = $participaciones->fetch_assoc()) {
                                        ?>
                                            <tr class="text-center">
                                                <td><?php echo $fila_participacion['usuario_nombre']; ?></td>
                                                <td class="italic"><?php echo $fila_participacion['concurso_nombre']; ?></td>
                                                <td class="bald fs-3"><?php echo $fila_participacion['puntuacion']; ?></td>
                                                <td><?php echo $fila_participacion['fecha']; ?></td>
                                                <td>
                                                    <a href="./eliminar_participacion.php?id_video=<?php echo $fila_participacion['id_video']; ?>" class="btn btn-warning">Eliminar Participación</a>
                                                </td>
                                            </tr>
                                        <?php
                                        }

                                        $con->close();
                                        ?>
                                    </tbody>
                                </table>
                            </div>

                        </div>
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