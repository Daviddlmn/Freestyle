<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Perfil</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">

</head>

<body>
    <?php
    require_once "../funciones/funciones.php";
    iniciophp();
    comprobarCookies();
    pinta_menu(verificarTipoUsuario());
    ?>
    <main>
        <?php
        if (!isset($_SESSION['usuario'])) {
            echo "<script> alert('No estás registrado')</script>";
            header("refresh:0; url='../index.php'");
        }
        ?>

        <section class="perfil container mt-5" id="estilos--perfil">
            <?php
            // Verificar si el usuario está autenticado
            if (!isset($_SESSION['usuario'])) {
                echo "<script> alert('No estás registrado')</script>";
                header("refresh:0; url='../index.php'");
                exit; // Terminar la ejecución del script para evitar que el resto de la página se procese
            }

            // Obtener el ID de usuario de la sesión
            $id_usuario = $_SESSION['id'];

            // Obtener la información del usuario
            $con = conectar();
            $query_usuario = "SELECT * FROM usuarios WHERE id_usuario = '$id_usuario'";
            $resultado_usuario = $con->query($query_usuario);
            $usuario = $resultado_usuario->fetch_assoc();

            // Obtener la cantidad de concursos activos en los que participa el usuario
            $query_concursos_activos = "SELECT COUNT(*) AS total_concursos_activos 
                                                            FROM participacion 
                                                            WHERE id_usuario = '$id_usuario' 
                                                            AND id_concurso IN (
                                                                SELECT id_concurso 
                                                                FROM concurso 
                                                                WHERE fecha_fin >= CURDATE()
                                                            )";
            $resultado_concursos_activos = $con->query($query_concursos_activos);
            if (!$resultado_concursos_activos) {
                die("Error en la consulta: " . $con->error);
            }
            $total_concursos_activos = $resultado_concursos_activos->fetch_assoc()['total_concursos_activos'];


            // Obtener la cantidad de concursos en los que ha participado el usuario
            $query_concursos_participados = "SELECT participacion.id_concurso, concurso.nombre, participacion.puntuacion, 
                                                        CASE 
                                                            WHEN concurso.fecha_fin < CURDATE() THEN 'finalizado' 
                                                            ELSE 'activo' 
                                                        END AS estado
                                                        FROM participacion 
                                                        INNER JOIN concurso 
                                                        ON participacion.id_concurso = concurso.id_concurso 
                                                        WHERE participacion.id_usuario = '$id_usuario'";
            $resultado_concursos_participados = $con->query($query_concursos_participados);
            ?>

            <div class="row justify-content-center">
                <div class="col-md-8">
                    <h2 class="text-white text-center">Perfil de <?php echo $_SESSION["usuario"] ?></h2>
                    <table class="table">
                        <tbody>
                            <tr>
                                <td><strong>Imagen de Perfil</strong></td>
                                <td class="text-center"><img src="../usuarios/<?php echo $usuario['foto']; ?>" class="img-fluid w-50 text-center " alt="Imagen de Perfil"></td>
                            </tr>
                            <tr>
                                <td><strong>Tipo de Usuario</strong></td>
                                <td class="text-center"><?php echo obtenerTipoUsuarioCompleto($usuario['tipo']); ?></td>
                            </tr>
                            <?php if (verificarTipoUsuario() == "F") : ?>
                                <tr>
                                    <td><strong>Concursos Activos en los que Participa</strong></td>
                                    <td class="text-center"><?php echo $total_concursos_activos; ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Concursos Participados</strong></td>
                                    <td>
                                    <div class="table-responsive">
    <table class="table">
        <thead>
            <tr>
                <th>Nombre del Concurso</th>
                <th>Puntuación</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if ($resultado_concursos_participados->num_rows > 0) {
                while ($row = $resultado_concursos_participados->fetch_assoc()) :
            ?>
                    <tr class="<?php echo ($row['estado'] == 'finalizado') ? 'concurso-finalizado' : 'concurso-activo'; ?>">
                        <td><?php echo $row['nombre']; ?></td>
                        <td><?php echo $row['puntuacion']; ?></td>
                        <td><?php echo ucfirst($row['estado']); ?></td>
                    </tr>
            <?php
                endwhile;
            } else {
                echo '<tr><td colspan="3">No hay concursos disponibles.</td></tr>';
            }
            ?>
        </tbody>
    </table>
</div>

                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                    <div class="d-flex justify-content-between mt-4 0">
                        <div class="text-center">
                            <button onclick="window.history.back()" class="btn btn-secondary">Volver Atrás</button>
                        </div>
                        <div class="text-center">
                            <a class="btn btn-warning" href="modificar-perfil.php">Modificar Perfil </a>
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