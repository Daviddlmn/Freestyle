<?php require_once "../funciones/funciones.php";
iniciophp();
?>

<body>
    <?php
    comprobarCookies();
    pinta_menu(verificarTipoUsuario());
    ?>
    <main>
        <section class="modificar">
            <div class="container mt-5">
                <div class="row justify-content-center text-center">
                    <div class="col-10 col-md-5 col-xl-4 ">
                        <h2 class="mb-4">Configuración de Perfil</h2>
                        <form action="actualizar_perfil.php" method="POST" enctype="multipart/form-data">
                            <div class="form-group">
                                <label for="nombre">Nombre</label>
                                <input type="text" class="form-control text-center" id="nombre" name="nombre" value="<?php echo $_SESSION['nombre']; ?>">
                            </div>
                            <div class="form-group">
                                <label for="usuario">Nombre de Usuario</label>
                                <input type="text" class="form-control text-center" id="usuario" name="usuario" value="<?php echo $_SESSION['usuario']; ?>">
                            </div>
                            <div class="form-group">
                                <label for="contrasena">Contraseña</label>
                                <input type="password" class="form-control text-center" id="contrasena" name="contrasena">
                            </div>
                            <div class="form-group">
                                <label for="foto">Foto de Perfil</label>
                                <input type="file" class="form-control text-center-file " id="foto" name="foto">
                            </div>
                            <div class="form-group d-flex justify-content-between align-items-center mt-3">
                                <div class="text-center ">
                                    <a onclick="window.history.back()" class="btn btn-secondary">Volver Atrás</a>
                                </div>
                                <button type="submit" class="btn btn-danger ">Guardar Cambios</button>
                                
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </section>
    </main>
    <?php pintar_footer(); ?>


</body>

</html>