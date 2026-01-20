<?php

function bootstrapCSS()
{
    echo '<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">';
}
function bootstrapJS()
{
    echo '<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>';
}
function conectar()
{
    $conectar = new mysqli("localhost", "root", "", "freestyle");
    $conectar->set_charset("UTF8");
    return $conectar;
}
// Dentro de la tabla usuario nos encontramos tipo: //'R', 'F', 'M', 'A'


function crearConectar()
{
    if (!isset($con)) {
        return $con = conectar();
    }
}
function comprobarCookies()
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
    if (isset($_COOKIE["sesion_usuario"])) {
        session_decode($_COOKIE["sesion_usuario"]);
    }
}
function comprueba_usuario()
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
    if (isset($_COOKIE["tipo"])) {
        session_decode($_COOKIE["tipo"]);
        // var_dump($_SESSION["id"]);
        return $_SESSION["tipo"];
    } elseif (isset($_SESSION["tipo"])) {
        return $_SESSION["tipo"];
    }
    return -1;
}


function datosUsuario($id)
{
    $con = conectar();
    $resultado = $con->query("select id_usuario, tipo from usuario where id_usuario='$id'");
    while ($fila = $resultado->fetch_array(MYSQLI_ASSOC)) {
        return $fila["tipo"];
    }
}


function CSS_INDEX()
{
    echo '<link rel="stylesheet" href="./estilo/estilos.css">';
}
function CSS()
{
    echo '<link rel="stylesheet" href="../estilo/estilos.css">';
}

function cerrarSesion()
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
    session_unset();
    session_destroy();
    setcookie("sesion_usuario", "", time() - 100, "/");
}

function fechaEspañol($fecha)
{
    // echo $fecha;
    setlocale(LC_ALL, "es-ES.UTF-8");
    $fechaArray = explode("-", $fecha);
    $fechaTimeStampt = mktime(0, 0, 0, $fechaArray[1], $fechaArray[2], $fechaArray[0]);
    return strftime("%d de %B de %Y", $fechaTimeStampt);
}
function fecha_actual()
{
    return $fecha_actual = date('Y-m-d');
}
function inicio()
{
    echo '<!DOCTYPE html>
    <html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Freestyle App</title>
        <link rel="icon" href="./logo/logo-freestyle-app.png" type="image/x-icon">

        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Fjalla+One&family=Lato:ital,wght@0,100;0,300;0,400;0,700;0,900;1,100;1,300;1,400;1,700;1,900&display=swap" rel="stylesheet">

        <link href="https://fonts.googleapis.com/css2?family=Lato:ital,wght@0,100;0,300;0,400;0,700;0,900;1,100;1,300;1,400;1,700;1,900&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="https://use.typekit.net/wjr0una.css">
        <link href="./style/style.css" rel="stylesheet">
        <?php require_once "./funciones/funciones.php" ?>
    </head> 
    ';
}
function iniciophp()
{
    echo '<!DOCTYPE html>
    <html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Freestyle App</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="icon" href="../logo/logo-freestyle-app.png" type="image/x-icon">
        <link href="../style/style.css" rel="stylesheet">
        <script src="../js/custom.js"></script>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Fjalla+One&family=Lato:ital,wght@0,100;0,300;0,400;0,700;0,900;1,100;1,300;1,400;1,700;1,900&display=swap" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Lato:ital,wght@0,100;0,300;0,400;0,700;0,900;1,100;1,300;1,400;1,700;1,900&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="https://use.typekit.net/wjr0una.css">
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    </head> 
    ';
}

function pinta_menu_index($tipo)
{
    echo
    '<header>
            <nav class="navbar navbar-expand-lg navbar-dark">
            <div class="container">
            <div> 
                <a class="navbar-brand" href="#">Freestyle App</a>
                <img src="./logo/freestyle.png" class="img-fluid logo--grande">
            </div>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">';
    if ($tipo == 'R') {
        echo

        '<li class="nav-item">
            <a class="nav-link" href="index.php">Inicio</a>
        </li>
            <li class="nav-item">
            <a class="nav-link" href="./php/rankings.php">Rankings</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="./php/temporadas.php">Temporadas</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="./php/perfil.php">Mi Perfil</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="./php/cerrarsesion.php">Cerrar Sesión</a>
        </li>';
    } elseif ($tipo == 'F') {
        echo
        '<li class="nav-item">
            <a class="nav-link" href="index.php">Inicio</a>
        </li>
            <li class="nav-item">
        <a class="nav-link" href="./php/rankings.php">Rankings</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="./php/temporadas.php">Temporadas</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="./php/perfil.php">Mi Perfil</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="./php/entrena.php">Entrena</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="./php/concursos.php">Concursos</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="./php/cerrarsesion.php">Cerrar Sesión</a>
        </li>';
    } elseif ($tipo == 'M') {
        echo
        '
        <li class="nav-item">
            <a class="nav-link" href="index.php">Inicio</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="./php/rankings.php">Rankings</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="./php/temporadas.php">Temporadas</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="./php/perfil.php">Mi Perfil</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="./php/concursos.php">Concursos</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="./php/cerrarsesion.php">Cerrar Sesión</a>
        </li>
    ';
    } elseif ($tipo == 'A') {
        echo
        '
        <li class="nav-item">
            <a class="nav-link" href="index.php">Inicio</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="./php/rankings.php">Rankings</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="./php/temporadas.php">Temporadas</a>
        </li>
        <li class="nav-item">
        <a class="nav-link" href="./php/perfil.php">Temporadas</a>
    </li>
        <li class="nav-item">
            <a class="nav-link" href="./php/adminUsuarios.php">Administrar Usuarios</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="./php/adminConcursos.php">Administrar Concursos</a>
        </li>
        <li class="nav-item">
        <a class="nav-link" href="./php/cerrarsesion.php">Cerrar Sesión</a>
        </li>
    ';
    } else {
        echo
        '                        
    <li class="nav-item">
        <a class="nav-link" href="index.php">Inicio</a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="./php/temporadas.php">Temporadas</a>
    </li>
    <li class="nav-item">
        <a class="nav-link" id="loginLink" href="#">Acceder</a>
    </li>';
    }
    echo
    '        </ul>
            </div>
        </div>
        </nav>
    </header>
    ';
}

function pinta_menu($tipo)
{
    echo
    '<header>
            <nav class="navbar navbar-expand-lg navbar-dark">
            <div class="container">
            <div> 
                <a class="navbar-brand" href="#">Freestyle App</a>
                <img src="../logo/freestyle.png" class="img-fluid logo--grande">
            </div>
                
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">';
    if ($tipo == 'R') {
        echo
        '
        <li class="nav-item">
         <a class="nav-link active" href="../index.php">Inicio</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="rankings.php">Rankings</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="temporadas.php">Temporadas</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="perfil.php">Mi Perfil</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="cerrarsesion.php">Cerrar Sesión</a>
    </li>';
    } elseif ($tipo == 'F') {
        echo
        '
        <li class="nav-item">
        <a class="nav-link active" href="../index.php">Inicio</a>
       </li>
       <li class="nav-item">
            <a class="nav-link" href="rankings.php">Rankings</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="temporadas.php">Temporadas</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="perfil.php">Mi Perfil</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="entrena.php">Entrena</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="concursos.php">Concursos</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="cerrarsesion.php">Cerrar Sesión</a>
        </li>';
    } elseif ($tipo == 'M') {
        echo
        '
        <li class="nav-item">
        <a class="nav-link active" href="../index.php">Inicio</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="rankings.php">Rankings</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="temporadas.php">Temporadas</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="perfil.php">Mi Perfil</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="concursos.php">Concursos</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="cerrarsesion.php">Cerrar Sesión</a>
        </li>
    ';
    } elseif ($tipo == 'A') {
        echo
        '
        <li class="nav-item">
            <a class="nav-link active" href="../index.php">Inicio</a>
       </li>
       <li class="nav-item">
            <a class="nav-link" href="rankings.php">Rankings</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="temporadas.php">Temporadas</a>
        </li>
        <li class="nav-item">
        <a class="nav-link" href="perfil.php">Mi Perfil</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="adminUsuarios.php">Administrar Usuarios</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="adminConcursos.php">Administrar Concursos</a>
        </li>
        <li class="nav-item">
        <a class="nav-link" href="cerrarsesion.php">Cerrar Sesión</a>
        </li>
    ';
    } else {
        echo
        '                        
    <li class="nav-item">
        <a class="nav-link" href="../index.php">Inicio</a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="temporadas.php">Temporadas</a>
    </li>
    <li class="nav-item">
        <a class="nav-link" id="loginLink" href="#">Acceder</a>
    </li>';
    }
    echo
    '        </ul>
            </div>
        </div>
        </nav>
    </header>
    ';
}

function pintar_footer()
{
    echo '<footer class="bg-dark text-white pt-5">
    <div class="container">
        <div class="row">
            <div class="col-md-4">
                <h5 class="mb-3">Enlaces rápidos</h5>
                <ul class="list-unstyled">
                    <li><a href="#" class="text-white">Inicio</a></li>
                    <li><a href="#" class="text-white">Temporadas</a></li>
                    <li><a href="#" class="text-white">Acceder</a></li>
                </ul>
            </div>
            <div class="col-md-4">
                <h5 class="mb-3">Contacto</h5>
                <address>
                    <strong>Freestyle App</strong><br>
                    123 Calle Principal<br>
                    Ciudad, País<br>
                    <abbr title="Teléfono">Tel:</abbr> (123) 456-7890
                </address>
            </div>
            <div class="col-md-4 text-center d-grid">
                <h5 class="mb-3">Síguenos</h5>
                <ul class="list-unstyled list-inline mb-0">
                    <li class="list-inline-item mx-2"><a href="#" target="_blank"><img src="../footer/face.png" alt="Facebook"></a></li>
                    <li class="list-inline-item mx-2"><a href="#" target="_blank"><img src="../footer/insta.png" alt="Instagram"></a></li>
                    <li class="list-inline-item mx-2"><a href="#" target="_blank"><img src="../footer/whats.png" alt="LinkedIn"></a></li>
                    <li class="list-inline-item mx-2"><a href="#" target="_blank"><img src="../footer/youtube.png" alt="YouTube"></a></li> 
                </ul>
            </div>
        </div>
        <div class="row mt-4">
            <div class="col-12 text-center">
                <p class="mb-0">&copy; 2026 Freestyle App. Todos los derechos reservados.</p>
            </div>
        </div>
    </div>
</footer>
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>';
}
function pintar_footer_index()
{
    echo '<footer class="bg-dark text-white pt-5">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <h5 class="mb-3">Enlaces rápidos</h5>
                    <ul class="list-unstyled">
                        <li><a href="#" class="text-white">Inicio</a></li>
                        <li><a href="#" class="text-white">Temporadas</a></li>
                        <li><a href="#" class="text-white">Acceder</a></li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h5 class="mb-3">Contacto</h5>
                    <address>
                        <strong>Freestyle App</strong><br>
                        123 Calle Principal<br>
                        Ciudad, País<br>
                        <abbr title="Teléfono">Tel:</abbr> (123) 456-7890
                    </address>
                </div>
                <div class="col-md-4 text-center d-grid">
                    <h5 class="mb-3">Síguenos</h5>
                    <ul class="list-unstyled list-inline mb-0 d-flex flex-wrap justify-content-around align-items-center">
                        <li class="list-inline-item mx-2"><a href="#" target="_blank"><img src="./footer/face.png" alt="Facebook"></a></li>
                        <li class="list-inline-item mx-2"><a href="#" target="_blank"><img src="./footer/insta.png" alt="Instagram"></a></li>
                        <li class="list-inline-item mx-2"><a href="#" target="_blank"><img src="./footer/whats.png" alt="LinkedIn"></a></li>
                        <li class="list-inline-item mx-2"><a href="#" target="_blank"><img src="./footer/youtube.png" alt="YouTube"></a></li> 
                    </ul>
                </div>
            </div>
            <div class="row mt-4">
                <div class="col-12 text-center">
                    <p class="mb-0">&copy; 2026 Freestyle App. Todos los derechos reservados.</p>
                </div>
            </div>
        </div>
    </footer>
            <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>';
}



function mostrarImagenUsuario()
{
    $con = conectar();
    $dato = $con->query("SELECT foto from usuarios where id_usuario=$_SESSION[id]");
    if ($fila = $dato->fetch_assoc()) {
        return $fila["foto"];
    }
}

function mostrarCincoUltimasPuntuaciones()
{
}
function perfilFreestyler($tipo)
{
    if ($tipo != "NR") {
        echo '
        <section class="perfil">
            <div class="container">
                <div class="row mb-4">
                    <div class="col text-center">
                        <h2 class="fs-1">Bienvenido ' . $_SESSION["usuario"] . '</h2>
                    </div>
                </div>
                <div class="row justify-content-center">
                    <div class="col-md-4 mb-4">
                        <!-- Aquí puedes mostrar la foto de perfil del usuario -->
                        <img src="../usuarios/' . mostrarImagenUsuario() . '" alt="Foto de Perfil" class="img-fluid rounded-circle">
                    </div>
                </div>';

        if ($tipo == "F") {
            echo '
                <div class="row">
                    <div class="col text-center">
                        <h3 class="fs-2">Información sobre tus concursos</h3>
                    </div>
                </div>
                <div class="row">
                    <div class="col">
                        <div class="table-responsive">
                            <table class="table table-dark table-striped table-bordered table-hover">
                                <thead>
                                    <tr class="text-center">
                                        <th class="text-warning">Concurso</th>
                                        <th class="text-warning">Puntuación</th>
                                        <th class="text-warning">Posición</th>
                                    </tr>
                                </thead>
                                <tbody>';

            // Aquí puedes obtener los datos del usuario y sus participaciones en concursos
            $con = conectar();
            $id_usuario = $_SESSION["id"]; // Suponiendo que tienes el ID del usuario en una sesión

            // Consulta para obtener los datos de participación del usuario en los concursos
            $consulta = $con->query("SELECT concurso.nombre AS nombre_concurso, participacion.id_concurso, participacion.puntuacion
                                      FROM participacion, concurso
                                      WHERE participacion.id_usuario = $id_usuario
                                      AND participacion.id_concurso = concurso.id_concurso
                                      ORDER BY participacion.puntuacion DESC
                                      LIMIT 5");

            while ($fila = $consulta->fetch_assoc()) {
                echo "<tr class='text-center'>";
                echo "<td class='text-white'>" . $fila['nombre_concurso'] . "</td>";
                echo "<td class='text-white fw-bold'>" . $fila['puntuacion'] . "</td>";

                $posicionC = $con->query("SELECT count(puntuacion) + 1 as posi FROM participacion WHERE id_concurso = $fila[id_concurso] AND puntuacion > $fila[puntuacion];");
                $posicion = $posicionC->fetch_assoc();
                echo "<td class='text-white fw-bold'>" . $posicion["posi"] . "</td>"; // Mostramos la posición del usuario
                echo "</tr>";
            }

            echo '
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
        ';
        }
        echo '
            </div>
        </section>
        ';
    }
}

function sectionUnoMain($tipodeusuario)
{
    if ($tipodeusuario == "NR") {
        return
            '
        <section class="banner">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 offset-lg-2">
                    <div class="jumbotron mt-5 text-center">
                        <h1 class="display-4">¡Bienvenido a Freestyle App!</h1>
                        <p class="lead">Conoce a otros freestylers, entrena con diferentes formatos, participa en concursos y más.</p>
                        <hr class="my-4">
                        <a class="btn btn-lg btn-orange" href="./php/registrar.php" role="button">Registrarse</a>
                    </div>
                </div>
            </div>

            <div class="row mt-5">
                <div class="col-md-4">
                    <i class="bi bi-person-fill feature-icon"></i>
                    <h2 class="feature-title">Conoce a otros freestylers</h2>
                    <p class="feature-description">Explora perfiles, conéctate con otros freestylers y crea una comunidad.</p>
                </div>
                <div class="col-md-4">
                    <i class="bi bi-trophy-fill feature-icon"></i>
                    <h2 class="feature-title">Participa en concursos</h2>
                    <p class="feature-description">Demuestra tu talento en los concursos y gana reconocimiento.</p>
                </div>
                <div class="col-md-4">
                    <i class="bi bi-chat-dots-fill feature-icon"></i>
                    <h2 class="feature-title">Aprende a imporvisar</h2>
                    <p class="feature-description">Mejora cada día tu freestyle gracias a nuestro programa de entrenamiento</p>
                </div>
            </div>
        </div>
    </section>
        ';
    }
}

function sesion($id, $nombre, $tipo, $usuario)
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
    $_SESSION["id"] = $id;
    $_SESSION["usuario"] = $usuario;
    $_SESSION["nombre"] = $nombre;
    $_SESSION["tipo"] = $tipo;

    $encode = session_encode();
    if (isset($_POST["recordar"]) && $_POST["recordar"] == "on") {
        $caducidad = time() + 60 * 60 * 24 * 30;
        setcookie("sesion_usuario", $encode, $caducidad, "/"); //30 dias;
    }
}

function verificarTipoUsuario()
{
    if (isset($_SESSION['tipo'])) {
        return $_SESSION['tipo'];
    } else {
        return 'NR';
    }
}
function obtenerTipoUsuarioCompleto($tipo)
{
    switch ($tipo) {
        case 'F':
            return 'Freestyler';
            break;
        case 'A':
            return 'Administrador';
            break;
        case 'R':
            return 'Registrado';
            break;
        default:
            return 'No registrado';
            break;
    }
}
function extractYoutubeId($url)
{
    if (preg_match('/(?:https?:\/\/)?(?:www\.)?(?:youtube\.com\/(?:[^\/\n\s]+\/\S+\/|(?:v|e(?:mbed)?)\/|\S*?[?&]v=)|youtu\.be\/)([a-zA-Z0-9_-]{11})/', $url, $matches)) {
        return $matches[1];
    }
    return false;
}
function validarLongitud($campo, $min, $max, $nombre_campo)
{
    if (strlen($campo) < $min || strlen($campo) > $max) {
        global $errors;
        $errors[] = "$nombre_campo debe tener entre $min y $max caracteres.";
    }
}
function modal_Index()
{
    echo '    <div class="modal fade" id="loginModal" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h5 class="modal-title" id="loginModalLabel">Inicio de Sesión</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="./php/acceder.php" method="POST" class="d-flex flex-column">
                    <div class="mb-3">
                        <input type="text" class="form-control" id="usuario" name="usuario" placeholder="Ingresa tu usuario">
                    </div>
                    <div class="mb-3">
                        <input type="password" class="form-control" id="contra" name="contra" placeholder="Ingresa tu contraseña">
                    </div>
                    <div class="mb-3">
                        <input type="checkbox" name="recordar" id="recordar">
                        <label for="recordar" class="text-dark">Recordar mi sesión</label>
                    </div>
                    <div class="mb-3 text-center">
                        <button type="submit" name="enviar" class="btn btn-orange btn-block mt-3">Iniciar Sesión</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>';
}
function modal()
{
    echo '    <div class="modal fade" id="loginModal" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h5 class="modal-title" id="loginModalLabel">Inicio de Sesión</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="acceder.php" method="POST" class="d-flex flex-column">
                    <div class="mb-3">
                        <input type="text" class="form-control" id="usuario" name="usuario" placeholder="Ingresa tu usuario">
                    </div>
                    <div class="mb-3">
                        <input type="password" class="form-control" id="contra" name="contra" placeholder="Ingresa tu contraseña">
                    </div>
                    <div class="mb-3">
                        <input type="checkbox" name="recordar" id="recordar">
                        <label for="recordar" class="text-dark">Recordar mi sesión</label>
                    </div>
                    <div class="mb-3 text-center">
                        <button type="submit" name="enviar" class="btn btn-orange btn-block mt-3">Iniciar Sesión</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>';
}
