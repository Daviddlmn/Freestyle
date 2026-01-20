<section class="pefil">
            <div class="container">
                <div class="row mb-4">
                    <div class="col text-center">
                        <h2 class="fs-1">Bienvenido</h2>
                    </div>
                </div>
                <div class="row justify-content-center">
                    <div class="col-md-4 mb-4">
                        <!-- Aquí puedes mostrar la foto de perfil del usuario -->
                        <?php $conectar?>
                        <img src="./usuarios/<?php echo mostrarImagenUsuario(); ?>" alt="Foto de Perfil" class="img-fluid rounded-circle">
                    </div>z
                </div>
                <div class="row">
                    <div class="col text-center">
                        <h3 class="fs-2">Información sobre tus concursos</h3>
                    </div>
                </div>
                <div class="row">
                    <div class="col">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th scope="col">Concurso</th>
                                    <th scope="col">Puntuación</th>
                                    <th scope="col">Posición</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                // Aquí puedes obtener los datos del usuario y sus participaciones en concursos
                                $con = conectar();
                                $id_usuario = $_SESSION["id"]; // Suponiendo que tienes el ID del usuario en una sesión

                                // Consulta para obtener los datos de participación del usuario en los concursos
                                $consulta = $con->query("SELECT concurso.nombre AS nombre_concurso, participacion.puntuacion FROM participacion, concurso WHERE participacion.id_usuario = $id_usuario AND participacion.id_concurso = concurso.id_concurso ORDER BY participacion.puntuacion DESC LIMIT 5");

                                // Inicializamos la posición del usuario
                                $posicion = 1;

                                // Iterar sobre los resultados y mostrarlos en la tabla
                                while ($fila = $consulta->fetch_assoc()) {
                                    echo "<tr>";
                                    echo "<td>" . $fila['nombre_concurso'] . "</td>";
                                    echo "<td>" . $fila['puntuacion'] . "</td>";
                                    echo "<td>" . $posicion . "</td>"; // Mostramos la posición actual
                                    echo "</tr>";
                                    // Incrementamos la posición para el siguiente registro
                                    $posicion++;
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </section>