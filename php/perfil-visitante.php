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
        if (isset($_GET['id']) && !empty($_GET['id'])) {
            $id_usuario_visitado = $_GET['id'];
            $con = conectar();
            $query_usuario_visitado = "SELECT * FROM usuarios WHERE id_usuario = '$id_usuario_visitado'";
            $resultado_usuario_visitado = $con->query($query_usuario_visitado);
            if ($resultado_usuario_visitado->num_rows > 0) {
                $usuario_visitado = $resultado_usuario_visitado->fetch_assoc();

                $query_concursos_activos_visitado = "SELECT COUNT(*) AS total_concursos_activos 
                                                        FROM participacion 
                                                        WHERE id_usuario = '$id_usuario_visitado' 
                                                        AND id_concurso IN (
                                                            SELECT id_concurso 
                                                            FROM concurso 
                                                            WHERE fecha_fin >= CURDATE()
                                                        )";
                $resultado_concursos_activos_visitado = $con->query($query_concursos_activos_visitado);
                if (!$resultado_concursos_activos_visitado) {
                    die("Error en la consulta: " . $con->error);
                }
                $total_concursos_activos_visitado = $resultado_concursos_activos_visitado->fetch_assoc()['total_concursos_activos'];


                $query_concursos_participados_visitado = "SELECT participacion.id_concurso, concurso.nombre, participacion.puntuacion, 
                                                    CASE 
                                                        WHEN concurso.fecha_fin < CURDATE() THEN 'finalizado' 
                                                        ELSE 'activo' 
                                                    END AS estado
                                                    FROM participacion 
                                                    INNER JOIN concurso 
                                                    ON participacion.id_concurso = concurso.id_concurso 
                                                    WHERE participacion.id_usuario = '$id_usuario_visitado'";
                $resultado_concursos_participados_visitado = $con->query($query_concursos_participados_visitado);
        ?>

                <div class="row justify-content-center">
                    <div class="col-md-8">
                        <h2 class="mb-4 text-white text-center">Perfil de <?php echo $usuario_visitado['nombre']; ?></h2>
                        <table class="table text-center">
                            <tbody>
                                <tr>
                                    <td><strong>Imagen de Perfil</strong></td>
                                    <td class="text-center"><img src="../usuarios/<?php echo $usuario_visitado['foto']; ?>" class="img-fluid w-50 text-center" alt="Imagen de Perfil"></td>
                                </tr>
                                <tr>
                                    <td><strong>Tipo de Usuario</strong></td>
                                    <td><?php echo obtenerTipoUsuarioCompleto($usuario_visitado['tipo']); ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Concursos Activos en los que Participa</strong></td>
                                    <td><?php echo $total_concursos_activos_visitado; ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Concursos Participados</strong></td>
                                    <td>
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
                                                if ($resultado_concursos_participados_visitado->num_rows > 0) {
                                                    while ($row = $resultado_concursos_participados_visitado->fetch_assoc()) :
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
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
        <?php
            } else {
                echo "<p>No se encontró información para el usuario visitado.</p>";
            }
        } else {
            echo "<p>No se proporcionó el ID del usuario visitado.</p>";
        }
        ?>
        <div class="col-12 text-center mt-4">
            <button onclick="window.history.back()" class="btn btn-secondary">Volver Atrás</button>
        </div>
    </section>
</main>

<?php pintar_footer(); ?>
<script src="../js/main.js"></script>
</body>

</html>
