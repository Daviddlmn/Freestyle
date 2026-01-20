<?php require_once "../funciones/funciones.php";
iniciophp();
?>

<body>
    <?php
        comprobarCookies();
        pinta_menu(verificarTipoUsuario());
    ?>
    <main>
       
    </main>
    <?php pintar_footer(); ?>

    <!-- registro -->
    if (!isset($_SESSION['usuario'])) {
            echo "<script> alert('No estás registrado')</script>";
            header("refresh:0; url='../index.php'");
        }
    
</body>

</html>