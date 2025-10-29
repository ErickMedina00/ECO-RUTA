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
    <title>Plástico</title>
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
        <h2 class="titulo-principal">Reciclaje del plástico</h2>
        <img src="imagenes/sr_reciclaje_plastico.jpg" alt="sr cargando bote con botellas de plastico" class="imagen-contenido">

        <p class="texto-destacado">El reciclaje del plástico es clave para reducir su impacto en los ecosistemas, especialmente en los océanos.
            Es en los mares y océanos donde se depositan el grueso de este tipo de residuos que en ocasiones quedan
            depositados en el fondo marino en forma de microplásticos. Reducir el consumo de envases utilizar bolsas
            reciclables y reciclar plástico es clave para ayudar al planeta.</p>

        <p class="texto-enfasis">Qué plásticos son reciclables</p>

        <p class="texto-destacado">No todos los plásticos son reciclables, dado que los materiales de los que están compuestos no permiten que
            puedan refundirse para formar nuevos depósitos de materia prima. Para identificar y separar los plásticos
            reciclables nos guiamos por el Código de Identificación Plástico o RIC (Resin Identification Code). Este
            código clasifica los plásticos reciclables en 7 categorías principales según su naturaleza. Podemos
            identificar aquellos envases que son de fácil reciclaje mediante este código.

            Sin embargo, no todo lo que llega al cubo amarillo es susceptible de reciclarse: muchos ciudadanos, sin duda
            con buenas intenciones, rellenan el cubo de plásticos que no llevan este código RIC. Además, cuando hay
            mezcla con otras sustancias el proceso de reciclaje se dificulta y obtienen menores rendimientos. Esto
            también es relevante para otros productos en los que el plástico se mezcla con otros componentes, como por
            ejemplo con conglomerado de madera.</p>
    </div>

    <div class="seccion-contenido">
        <h2 class="titulo-principal">Cómo reciclar plástico en casa</h2>
        <p class="texto-destacado">En casa podemos utilizar diversas estrategias para mejorar nuestro consumo de plástico: recordemos que lo
            primero es reducir el consumo y reutilizar los plásticos. Para reducir podemos comprar a granel, utilizar
            bolsas de tela, termos en vez de vasos de café de un solo uso, tuppers en vez de comida precocinada (nuestra
            salud lo agradecerá), utilizar aceiteras y otros recipientes de varios usos, utilizar copas menstruales en
            vez de compresas y tampones, no comprar cosas que no necesitemos... las posibilidades son
            infinitas.Relacionado directamente con la idea de reducir la basura, surgió el Zero waste o Basura cero.
            Igualmente, podemos reutilizar envases de forma rutinaria. No obstante, reducir y reutilizar tiene un
            límite.</p>
        
        <h3 class="subtitulo">Te proponemos entonces varias manualidades para reciclar plásticos:</h3>

        <div class="lista-contenido">
            <p><strong>Juguetes:</strong> reciclar puede convertirse en una fuente de diversión para los más pequeños, que además pueden
            aprender el valor del reciclaje fabricando sus propios juguetes.</p>
            
            <p><strong>Adornos y accesorios:</strong> hay múltiples ejemplos de bisutería, escultura, adornos para la casa, etc con
            materiales plásticos reciclados. Desarrolla tu creatividad y busca tu forma propia.
            Uno de los plásticos más fáciles de reutilizar son los tapones de las botellas, así que aquí podrás conocer
            varias <a href="https://www.ecologiaverde.com/ideas-para-reciclar-tapones-de-botella-362.html" class="enlace-destacado">Ideas para
                reciclar tapones de botellas de plástico</a></p>
        </div>
        
        <p class="texto-enfasis">¿Quieres saber más de cómo reciclar?</p>
        
        <div class="lista-contenido">
            <ul>
                <li><a href="https://www.bing.com/videos/riverview/relatedvideo?q=VIEOS+DE+COMO+RESICLAR+EL+PLASTICO+&mid=1F7F97BC190BBEB8B9D01F7F97BC190BBEB8B9D0&FORM=VIRE&ajaxhist=0&ajaxserp=0" class="enlace-destacado">Reciclar Plásticos - Instructivos</a></li>
                <li><a href="https://www.bing.com/videos/riverview/relatedvideo?q=VIEOS+DE+COMO+RESICLAR+EL+PLASTICO+&mid=E8137AA53A9D3B3B0398E8137AA53A9D3B3B0398&FORM=VIRE&ajaxhist=0&ajaxserp=0" class="enlace-destacado">33 IDEAS DE CÓMO REUTILIZAR PLÁSTICO EN CASA</a></li>
                <li><a href="https://www.bing.com/videos/riverview/relatedvideo?&q=VIEOS+DE+COMO+RESICLAR+EL+PLASTIco+en+casa+y+llevarlo+al+punto+de+reciclaje&&mid=4EC22FC81894C7C84EEB4EC22FC81894C7C84EEB&&FORM=VRDGAR" class="enlace-destacado">Maceta hecha de botellas</a></li>
            </ul>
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