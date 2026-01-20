<?php
require_once "../funciones/funciones.php";
iniciophp();
?>

<body>
<?php
comprobarCookies();
pinta_menu(verificarTipoUsuario());
?>

<main class="container py-5">
  <section class="temporadas text-center">
    <h2 class="mb-5 display-5 text-white fw-bold">Todas las temporadas</h2>

    <div class="row g-4">
      <?php
      $con = conectar();
      if ($con->connect_error) {
        die("Error de conexión: " . $con->connect_error);
      }

      $query_temporadas = "SELECT * FROM temporada ORDER BY fecha_inicio DESC";
      $resultado_temporadas = $con->query($query_temporadas);

      if ($resultado_temporadas->num_rows > 0) {
        while ($temporada = $resultado_temporadas->fetch_assoc()) {
      ?>
        <div class="col-12 col-md-6 col-lg-4">
          <div class="card h-100 bg-dark text-light temporada-card">
            <div class="card-body">

              <h5 class="card-title text-center mb-4 fs-3">
                <?= $temporada['nombre']; ?>
              </h5>

              <ul class="list-group list-group-flush concursos-list">
                <?php
                $query_concursos = "
                  SELECT 
                    concurso.id_concurso AS id_con,
                    concurso.fecha_inicio,
                    concurso.fecha_fin,
                    concurso.nombre AS nombre_concurso,
                    COUNT(participacion.id_usuario) AS num_participantes
                  FROM concurso
                  LEFT JOIN participacion ON concurso.id_concurso = participacion.id_concurso
                  WHERE id_temporada = {$temporada['id_temporada']}
                  GROUP BY concurso.id_concurso
                  ORDER BY fecha_fin DESC
                ";

                $resultado_concursos = $con->query($query_concursos);

                if ($resultado_concursos->num_rows > 0) {
                  while ($concurso = $resultado_concursos->fetch_assoc()) {
                ?>
                  <li class="list-group-item concurso-item">
                    <h6><?= $concurso['nombre_concurso']; ?></h6>

                    <p>Participantes: <?= $concurso['num_participantes']; ?></p>
                    <p>Inicio: <?= fechaEspañol($concurso['fecha_inicio']); ?></p>
                    <p>Fin: <?= fechaEspañol($concurso['fecha_fin']); ?></p>

                    <?php
                    if ($concurso['fecha_fin'] < date('Y-m-d')) {
                      $query_ganador = "
                        SELECT usuarios.nombre AS nombreUsuario
                        FROM participacion
                        JOIN usuarios ON participacion.id_usuario = usuarios.id_usuario
                        WHERE id_concurso = {$concurso['id_con']}
                        ORDER BY puntuacion DESC
                        LIMIT 1
                      ";
                      $resultado_ganador = $con->query($query_ganador);

                      if ($resultado_ganador->num_rows > 0) {
                        $ganador = $resultado_ganador->fetch_assoc();
                        echo "<span class='estado estado--finalizado'>Ganador: {$ganador['nombreUsuario']}</span>";
                      } else {
                        echo "<span class='estado estado--finalizado'>Sin ganador</span>";
                      }
                    } else {
                      echo "<span class='estado estado--activo'>En curso</span>";
                    }
                    ?>
                  </li>
                <?php
                  }
                } else {
                  echo "<li class='list-group-item concurso-item'>No hay concursos</li>";
                }
                ?>
              </ul>

            </div>
          </div>
        </div>
      <?php
        }
      } else {
        echo "<p class='text-white'>No hay temporadas disponibles.</p>";
      }

      $con->close();
      ?>
    </div>
  </section>
</main>

<?php modal(); ?>
<?php pintar_footer(); ?>

<script src="../js/main.js"></script>
</body>
</html>
   