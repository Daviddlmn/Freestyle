<?php require_once "../funciones/funciones.php";
iniciophp();
?>

<body>
    <?php
    comprobarCookies();
    pinta_menu(verificarTipoUsuario());
    ?>

    <section class="entrena-container mx-auto mt-4 mb-4">
        <h1>Entrena</h1>
        <select id="baseSelectorEntrena">
            <option value="">Seleccione una base</option>
        </select>
        <button id="playButton">Reproducir</button>
        <audio id="audioPlayer" controls></audio>
        <select id="formatSelector">
            <option value="">Seleccione un formato</option>
            <option value="palabras">1 Palabras cada 10 segundos</option>
            <option value="palabras2">1 Palabras cada 5 segundos</option>
            <option value="palabras3">2 Palabras cada 10 segundos</option>
            <option value="palabras4">1 Palabras cada 2 segundos</option>
            <option value="imagenes">Imágenes cada 10 segundos</option>
            <option value="historia">Crear Historia</option>
        </select>
        <button id="startTrainingButton">Iniciar Entrenamiento</button>
        <button id="backToGeneralButton">Volver a Generar</button>
        <div class="output" id="output"></div>
    </section>

    <main>

    </main>
    <?php pintar_footer(); ?>
    <?php modal();?>
    <script src="../js/main.js"></script>
    <script src="../js/custom.js"></script>
</body>

</html>