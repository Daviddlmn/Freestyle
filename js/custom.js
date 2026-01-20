document.addEventListener("DOMContentLoaded", function () {

    const selectorBaseEntrenamiento = document.getElementById('baseSelectorEntrena');
    const selectorFormato = document.getElementById('formatSelector');
    const botonIniciarEntrenamiento = document.getElementById('startTrainingButton');
    const botonVolverAGeneral = document.getElementById('backToGeneralButton');
    const salida = document.getElementById('output');

    let intervaloPalabras, intervaloImagenes, temporizador;

    if (selectorBaseEntrenamiento && selectorFormato && botonIniciarEntrenamiento && botonVolverAGeneral && salida) {
        // Obtener la lista de bases desde la API
        fetch('api.php')
            .then(response => response.json())
            .then(data => {
                data.forEach(base => {
                    const opcion = document.createElement('option');
                    opcion.value = base.url;
                    opcion.textContent = base.nombre;
                    selectorBaseEntrenamiento.appendChild(opcion);
                });
            })
            .catch(error => console.error('Error al obtener las bases:', error));

        // Agrega evento de cambio al select de bases
        selectorBaseEntrenamiento.addEventListener('change', function () {
            const baseSeleccionada = selectorBaseEntrenamiento.value;
            reproducirAudio(baseSeleccionada);
            limpiarIntervalos();
            salida.innerHTML = '';
            selectorFormato.value = '';
        });

        // Agrega evento de cambio al select de formatos
        selectorFormato.addEventListener('change', function () {
            const baseSeleccionada = selectorBaseEntrenamiento.value;
            const formatoSeleccionado = selectorFormato.value;
            limpiarIntervalos();
            salida.innerHTML = '';
            reproducirAudio(baseSeleccionada);
            switch (formatoSeleccionado) {
                case 'palabras':
                    iniciarEntrenamientoPalabras(baseSeleccionada);
                    break;
                case 'palabras2':
                    iniciarEntrenamientoPalabras2(baseSeleccionada);
                    break;
                case 'palabras3':
                    iniciarEntrenamientoPalabras3(baseSeleccionada);
                    break;
                case 'palabras4':
                    iniciarEntrenamientoPalabras4(baseSeleccionada);
                    break;
                case 'imagenes':
                    iniciarEntrenamientoImagenes(baseSeleccionada);
                    break;
                case 'historia':
                    iniciarEntrenamientoHistoria(baseSeleccionada);
                    break;
                default:
                    alert('Formato de entrenamiento no válido.');
            }
            temporizador = setTimeout(() => {
                limpiarIntervalos();
                salida.innerHTML = '';
                selectorFormato.value = '';
                botonVolverAGeneral.textContent = 'Volver a Generar';
            }, 1200000); // 120 segundos
        });

        botonIniciarEntrenamiento.addEventListener('click', function () {
            const baseSeleccionada = selectorBaseEntrenamiento.value;
            const formatoSeleccionado = selectorFormato.value;
            if (baseSeleccionada && formatoSeleccionado) {
                limpiarIntervalos();
                salida.innerHTML = '';
                switch (formatoSeleccionado) {
                    case 'palabras':
                        iniciarEntrenamientoPalabras(baseSeleccionada);
                        break;
                    case 'palabras2':
                        iniciarEntrenamientoPalabras2(baseSeleccionada);
                        break;
                    case 'palabras3':
                        iniciarEntrenamientoPalabras3(baseSeleccionada);
                        break;
                    case 'palabras4':
                        iniciarEntrenamientoPalabras4(baseSeleccionada);
                        break;
                    case 'imagenes':
                        iniciarEntrenamientoImagenes(baseSeleccionada);
                        break;
                    case 'historia':
                        iniciarEntrenamientoHistoria(baseSeleccionada);
                        break;
                    default:
                        alert('Formato de entrenamiento no válido.');
                }
                temporizador = setTimeout(() => {
                    limpiarIntervalos();
                    salida.innerHTML = '';
                    selectorFormato.value = '';
                    botonVolverAGeneral.textContent = 'Volver a Generar';
                }, 120000); // 120 segundos
            } else {
                alert('Por favor, seleccione una base y un formato de entrenamiento.');
            }
        });

        botonVolverAGeneral.addEventListener('click', function () {
            limpiarIntervalos();
            salida.innerHTML = '';
            selectorFormato.value = '';
            botonVolverAGeneral.textContent = 'Volver a Generar';
        });

        // Funciones de entrenamiento y manipulación del DOM...
    }

    function limpiarIntervalos() {
        clearInterval(intervaloPalabras);
        clearInterval(intervaloImagenes);
        clearTimeout(temporizador);
        intervaloPalabras = null;
        intervaloImagenes = null;
        temporizador = null;
    }

    async function obtenerListaPalabrasEspanol() {
        try {
            const respuesta = await fetch('https://raw.githubusercontent.com/bitcoinjs/bip39/master/ts_src/wordlists/spanish.json');
            const listaPalabras = await respuesta.json();
            return listaPalabras;
        } catch (error) {
            console.error('Error cargando las palabras', error);
            return [];
        }
    }

    async function iniciarEntrenamientoPalabras(baseSeleccionada) {
        salida.textContent = 'Entrenamiento de palabras iniciado...';
        const listaPalabrasEspanol = await obtenerListaPalabrasEspanol();
        intervaloPalabras = setInterval(() => {
            const palabrasSeleccionadas = [];
            while (palabrasSeleccionadas.length < 1) {
                const palabra = listaPalabrasEspanol[Math.floor(Math.random() * listaPalabrasEspanol.length)];
                if (!palabrasSeleccionadas.includes(palabra)) {
                    palabrasSeleccionadas.push(palabra);
                }
            }
            salida.textContent = palabrasSeleccionadas.join(', ');
        }, 10000); // 10 segundos
    }

    async function iniciarEntrenamientoPalabras2(baseSeleccionada) {
        salida.textContent = 'Entrenamiento de palabras iniciado...';
        const listaPalabrasEspanol = await obtenerListaPalabrasEspanol();
        intervaloPalabras = setInterval(() => {
            const palabrasSeleccionadas = [];
            while (palabrasSeleccionadas.length < 1) {
                const palabra = listaPalabrasEspanol[Math.floor(Math.random() * listaPalabrasEspanol.length)];
                if (!palabrasSeleccionadas.includes(palabra)) {
                    palabrasSeleccionadas.push(palabra);
                }
            }
            salida.textContent = palabrasSeleccionadas.join(', ');
        }, 5000); // 5 segundos
    }

    async function iniciarEntrenamientoPalabras3(baseSeleccionada) {
        salida.textContent = 'Entrenamiento de palabras iniciado...';
        const listaPalabrasEspanol = await obtenerListaPalabrasEspanol();
        intervaloPalabras = setInterval(() => {
            const palabrasSeleccionadas = [];
            while (palabrasSeleccionadas.length < 2) {
                const palabra = listaPalabrasEspanol[Math.floor(Math.random() * listaPalabrasEspanol.length)];
                if (!palabrasSeleccionadas.includes(palabra)) {
                    palabrasSeleccionadas.push(palabra);
                }
            }
            salida.textContent = palabrasSeleccionadas.join(', ');
        }, 10000); // 10 segundos
    }

    async function iniciarEntrenamientoPalabras4(baseSeleccionada) {
        salida.textContent = 'Entrenamiento de palabras iniciado...';
        const listaPalabrasEspanol = await obtenerListaPalabrasEspanol();
        intervaloPalabras = setInterval(() => {
            const palabrasSeleccionadas = [];
            while (palabrasSeleccionadas.length < 1) {
                const palabra = listaPalabrasEspanol[Math.floor(Math.random() * listaPalabrasEspanol.length)];
                if (!palabrasSeleccionadas.includes(palabra)) {
                    palabrasSeleccionadas.push(palabra);
                }
            }
            salida.textContent = palabrasSeleccionadas.join(', ');
        }, 2000); // 2 segundos
    }

    function iniciarEntrenamientoImagenes(baseSeleccionada) {
        salida.textContent = 'Entrenamiento de imágenes iniciado...';

        function obtenerUrlImagenAleatoria(ancho, alto) {
            // Añade un parámetro de consulta único a la URL
            return `https://picsum.photos/${ancho}/${alto}?random=${new Date().getTime()}`;
        }

        function actualizarImagen() {
            const ancho = 600;
            const alto = 400;
            const urlImagen = obtenerUrlImagenAleatoria(ancho, alto);
            salida.innerHTML = `<img src="${urlImagen}" alt="Imagen Aleatoria">`;
        }

        actualizarImagen();

        intervaloImagenes = setInterval(() => {
            actualizarImagen();
        }, 10000); // 10 segundos
    }

    function iniciarEntrenamientoHistoria(baseSeleccionada) {
        salida.textContent = 'Entrenamiento de historia iniciado...';
        const iniciosDeHistoria = [
            'Érase una vez, en un lugar muy lejano...',
            'Había una vez, en una tierra mágica...',
            'En un tiempo antiguo, en un reino perdido...',
            'Bajo la luz de la luna, en un bosque encantado...',
            'A orillas de un río cristalino, en una época olvidada...',
            'En lo más profundo de una cueva misteriosa, hace mucho tiempo...',
            'Entre las nubes, en una ciudad flotante...',
            'En las páginas de un libro antiguo, en una biblioteca secreta...',
            'Más allá del mar, en una isla desconocida...',
            'A la sombra de las montañas, en un valle escondido...',
            'En el corazón del desierto, donde los vientos cantan...',
            'Dentro de un castillo encantado, cuando las estrellas brillan...',
            'A través de un portal mágico, en un mundo paralelo...'
        ];
        const inicio = iniciosDeHistoria[Math.floor(Math.random() * iniciosDeHistoria.length)];
        salida.textContent = inicio;
    }

    function reproducirAudio(baseSeleccionada) {
        const reproductorAudio = document.getElementById('audioPlayer');
        reproductorAudio.src = baseSeleccionada;
        reproductorAudio.play();
    }


});