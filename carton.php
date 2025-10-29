<?php
session_start();
if (!isset($_SESSION['user_name'])) {
    header("Location: loginform.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/styleSesionInicio.css">
    <link rel="stylesheet" href="css/style.css">
    <title>Reciclaje del Cartón</title>
</head>
<body>
    <div id="navbar-container"></div>

    <script>
        fetch('navbar1.php')
            .then(response => response.text())
            .then(data => {
                document.getElementById('navbar-container').innerHTML = data;
            })
            .catch(error => console.error('Error cargando el navbar:', error));
    </script>
    <div class="seccion-contenido">
    <div class="seccion-contenido">

    <h2 class="titulo-principal">Reciclaje del Carton</h2>

    <img src="imagenes/carton_reciclaje.jpg" alt="carton el papel e baño con una planta" class="imagen-contenido">

    <p class="texto-destacado">El reciclaje de cartón es el proceso mediante el cual las cajas, embalajes y otros productos hechos de cartón
        usados se recogen, seleccionan, procesan y transforman para que puedan reutilizarse como materia prima y
        convertirse en nuevos productos de cartón o papel.</p>

    <p class="texto-destacado">En general, reciclar significa “recoger y procesar materiales que de otro modo se tirarían como basura, y
        convertirlos en nuevos productos”.</p>

    <p class="texto-destacado">En el caso del cartón, además de recuperar el material valioso, se evita que el cartón termine en vertederos,
        donde al degradarse puede liberar gases de efecto invernadero como el metano.
        El cartón es un material muy usado (embalajes, cajas, etc.) y su reciclaje contribuye a la economía circular:
        reutilización de recursos en lugar de tomar nuevos constantemente.</p>
    
        </div>
    <div class="seccion-contenido">
    <h2 class="titulo-principal">¿Cómo se recicla el cartón?</h2>

    <p class="texto-destacado">El proceso completo industrial incluye varias etapas clave, desde la recolección hasta la transformación en nuevo
        material.
    <br>
    <strong>A continuación te explico los pasos principales:</strong></p>

    <li><strong class="texto-enfasis">Recolección y separación</strong></li>

    <ul>En los hogares y empresas se separa el cartón del resto de residuos para evitar mezclas que lo contaminan.</ul>
    <ul>Luego el cartón se envía desde los contenedores al sistema de transporte hacia plantas de reciclaje.
        Gestión de Residuos</ul>
    <ul>En la planta se clasifica según tipo, calidad, tamaño, etc.</ul>

    <li><strong class="texto-enfasis">Procesamiento del cartón</strong></li>

    <ul>Una vez se clasifica, el cartón se compacta (por ejemplo en balas) para facilitar su transporte.</ul>
    <ul>Luego se somete a procesos de trituración o desintegración, mezclado con agua para formar una masa de fibra.
    <br>    
    <strong>Ejemplo:</strong> uso de “pulper” para deshacer fibras.
    </ul>
    <ul>Se eliminan impurezas: tinta, grapas, adhesivos, plásticos que estaban unidos al cartón original.</ul>
    <ul>Finalmente, la fibra resultante se prensa, se seca y se convierte en nuevo cartón o papel reciclado.</ul>

    <li><strong class="texto-enfasis">Fabricación del nuevo producto</strong></li>

    <ul>Con la fibra reciclada se pueden fabricar nuevas cajas de cartón, papel, embalajes, etc.</ul>
    <ul>Es importante que el cartón esté lo menos contaminado posible para que las fibras sean reutilizables con
        calidad.
        Legro</ul>

    <li><strong class="texto-enfasis">Distribución y reutilización</strong></li>

    <ul>El producto reciclado vuelve a la cadena: el cartón reciclado se convierte en nuevos embalajes, que luego
        llegarán
        al consumidor, generando el ciclo de uso-reciclaje.</ul>

    <p class="texto-destacado">Este ciclo permite que el cartón tenga “vida útil” más allá de su primer uso, reduciendo el uso de materias
        primas vírgenes (madera, agua, energía) y reduciendo residuos.</p>

    </div>
    <div class="seccion-contenido">
    <h2 class="titulo-principal">Cómo reciclar cartón en casa</h2>

    <p class="texto-destacado">Para los amantes de las plantas os traemos una fantástica idea, usar los cartones de huevos como semilleros o
        germinadores, pues en ellos pueden germinar las semillas que más tarde serán trasplantadas a una maceta. <a
            href="https://www.ecologiaverde.com/como-hacer-un-semillero-2459.html">Aquí
            puedes aprender sobre Cómo hacer un semillero.</a></p>

    <h3 class="subtitulo">Cómo reciclar cartón de papel higiénico</h3>
    
    <div class="lista-contenido">

    <p class="texto-destacado">Este cartón también al igual que el anterior, se deposita en el contenedor azul. Son muchas las ideas para
        reciclar cartón con manualidades, 
        
        <strong>algunos ejemplos son:</strong></p>

    <ul><strong class="texto-enfasis">Binoculares para los más pequeños:</strong>
        solo necesitamos dos rollos de papel, un poco de imaginación para decorarlos y
        una cuerda para colgarlos al cuello.</ul>
    <ul><strong class="texto-enfasis">Marcos para colocar las fotos:</strong>
        también hay ideas para los aficionados a la fotografía, pues se pueden hacer unos
        bonitos marcos para fotos de formas muy distintas y después pintarlos al gusto.</ul>
    <ul><strong class="texto-enfasis">Bolos:</strong>
        se pueden decorar con pinturas y luego apilarlos para jugar a los bolos con cualquier pelota que tengan los
        niños.</ul>
    <ul><strong class="texto-enfasis">Botes para lápices:</strong>
        también se pueden hacer botes para poner lápices y bolígrafos en el escritorio, tan solo es
        necesario decorarlos un poco a nuestro gusto y ponerles otro trozo de cartón pegado con pegamento o cola blanca
        como
        base.</ul>
        </div>
    
    </div>

    <div class="seccion-contenido">
    <h2 class="titulo-principal">¿Cómo lo puedo reciclar para poderlo llevar al punto de reciclaje?</h2>
    <img src="imagenes/cartones_amarrados.webp" alt="cartones amarrados y juntos para que se los lleven a reciclar" class="imagen-contenido">
    <p><strong>Aquí algunos pasos prácticos para que el cartón que generas en tu hogar esté listo para llevar a un punto de
        reciclaje:</strong></p>

    <ul>Asegúrate de que las cajas estén vacías (sin objetos, sin relleno, sin basura dentro).</ul>

    <ul>Elimina plásticos, cintas adhesivas, grapas, etiquetas grandes que puedan impedir el reciclaje correcto.</ul>

    <ul>Aplana o dobla las cajas: esto reduce volumen y facilita agrupamiento. Muchos centros de reciclaje prefieren que
        los
        materiales estén compactados.</ul>

    <ul>Separa los cartones limpios de los que están contaminados (por ejemplo: grasa de comida, aceite, residuos de
        comida
        pegados). Los contaminados pueden causar que el lote sea rechazado.</ul>

    <ul>Transporta el cartón por separado al contenedor o punto de recogida de tu localidad (pregunta cuál es el
        contenedor
        adecuado para tu área: muchas veces el “contenedor azul” es para papel/cartón).</ul>

    <ul>Si tienes mucho cartón, agrupa varias piezas y, si lo permite tu municipio, llévalas a un centro de reciclaje o
        acopio de residuos valorables.</ul>

    <p class="texto-destacado"><strong class="texto-enfasis">Consejo adicional:</strong> revisa las normas de reciclaje de tu municipio: cada localidad puede tener
        reglas específicas
        para los materiales, para el momento de recogida, para la limpieza, etc.</p>
    
    <a
        href="https://www.bing.com/videos/riverview/relatedvideo?&q=vido+de+reciclaje+del+carton+en+casa+y+la+manera+de+reciclarlo&&mid=630205458409F87D6BFE630205458409F87D6BFE&&FORM=VRDGAR">video
        de reciclaje del carton</a>
    
        </div>
    </div>
    <script>
        function toggleMenu() {
            document.getElementById('menuLateral').classList.toggle('visible');
            const boton = document.getElementById('contenedorHamburguesa');
            boton.classList.toggle('activo');
        }
        
        function changePage1() {
            window.location.href = "recomendaciones.php";
        }
        
        function changePage2() {
            window.location.href = "tipos_de_reciclaje.php";
        }
        
        function changePage3() {
            window.location.href = "mapa2.php";
        }
        function changePage4() {
            window.location.href = "juegos.php";
        }
    </script>
</body>
</html>