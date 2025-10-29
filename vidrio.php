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
    <title>Reciclaje del Vidrio</title>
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
    
    <h2 class="titulo-principal">El reciclaje de vidrio es un proceso esencial que ayuda a conservar el medio ambiente, reduce la
        contaminación y
        promueve la sostenibilidad.</h2>
    <p class="texto-destacado">Importancia del Reciclaje de Vidrio
        Reciclar vidrio es fundamental para reducir la cantidad de residuos que terminan en vertederos y para conservar
        recursos naturales. El vidrio es un material 100% reciclable, lo que significa que puede ser reciclado
        infinitamente
        sin perder calidad. Esto contribuye a disminuir la necesidad de extraer nuevas materias primas, como la arena y
        el
        carbonato de sodio, y reduce el consumo de energía en la producción de nuevos envases.</p>

    <h3 class="subtitulo">Cómo Reciclar Vidrio en Casa</h3>
    <img src="imagenes/vidrio_en_el_bote.jpg" alt="imagen reciclar el vidrio">
    <p class="texto-destacado">el reciclaje del vidrio es un proceso sencillo que puede ser implementado en la rutina diaria de cualquier hogar.
        Separar los envases de vidrio de otros tipos de residuos, mantenerlos limpios y llevarlos al punto de recogida
        más cercano son pasos que cualquiera puede seguir. Iniciar esta actividad no solo fomenta hábitos ecológicos en
        la familia, sino que también puede servir como un ejemplo para la comunidad, promoviendo una mayor conciencia
        sobre la importancia del reciclaje y la protección del planeta.</p>
    <h3 class="subtitulo">Cómo empezar a reciclar vidrio en tu hogar</h3>
    <p class="texto-destacado">Lo primero que debes hacer es establecer un lugar específico para almacenar los envases de vidrio. Puede ser una
        caja, un contenedor o un espacio en tu cocina. Asegúrate de que esté claramente etiquetado para que todos los
        miembros de la familia sepan dónde depositar los envases. La organización es clave para mantener el reciclaje en
        el día a día.</p>

    <p>Una vez que tengas tu espacio designado, es importante que entiendas qué tipos de vidrio son reciclables.
        Generalmente,
    <br>
    <strong>puedes reciclar:</strong></p>

    <ul><strong class="texto-enfasis">Botellas de vidrio</strong></ul>
    <ul><strong class="texto-enfasis">Frascos de alimentos</strong></ul>
    <ul><strong class="texto-enfasis">Tarros de bebidas</strong></ul>
    <p class="texto-destacado">Sin embargo, hay algunos tipos de vidrio que no son aptos para el reciclaje, como el vidrio templado (ventanas,
        espejos) o los productos de cerámica. Infórmate sobre las normativas locales para asegurarte de que estás
        reciclando de manera adecuada.</p>

    <p class="texto-destacado">Además, recuerda que antes de depositar los envases en el contenedor de reciclaje, debes enjuagarlos para
        eliminar restos de alimentos o bebidas. Esto no solo ayuda a mantener limpio el contenedor de reciclaje, sino
        que también asegura que el vidrio reciclado sea de buena calidad. Pequeños hábitos como este pueden contribuir
        enormemente a la eficacia del proceso de reciclaje.</p>


    <p class="texto-destacado">Finalmente, para motivar a tu familia a participar en el reciclaje de vidrio, considera hacer un juego o un reto.
        Puedes establecer metas sobre la cantidad de vidrio que pueden reciclar en un mes y recompensar a los niños por
        su participación. Transformar el reciclaje en una actividad divertida puede ayudar a crear conciencia y fomentar
        prácticas sostenibles en el hogar.</p>

    <h3 class="subtitulo">Consejos prácticos para el reciclaje de vidrio</h3>
    <p class="texto-destacado">Una de las claves para un reciclaje eficiente es asegurarte de que los envases de vidrio estén limpios antes de
        depositarlos en el contenedor.</p>
    <p class="texto-destacado"><strong>A continuación te ofrecemos algunos consejos prácticos para facilitar este proceso:</strong></p>

    <ul>Enjuaga los frascos y botellas con agua para eliminar restos de alimentos o líquidos.</ul>
    <ul>Retira las tapas de metal o plástico, ya que no son reciclables junto con el vidrio.</ul>
    <ul>Evita romper el vidrio, ya que los fragmentos pueden dificultar el proceso de reciclaje.</ul>
    <p class="texto-destacado">Además, es importante estar informado sobre las pautas específicas de reciclaje en tu localidad. Si quieres saber
        donde dejar tu Reciclaje de Virdrio entra al enlace.</p>
    <ul><a href="mapa2.php">puntos de Reciclaje Ciudad Victoria</a></ul>

    <h3 class="subtitulo">Errores comunes al reciclar vidrio y cómo evitarlos</h3>
    <p class="texto-destacado">Uno de los errores más frecuentes es no limpiar adecuadamente los envases de vidrio antes de reciclarlos. La
        residuos de alimentos o líquidos pueden contaminar el vidrio reciclado, lo que puede hacer que no sea aceptado
        en las plantas de reciclaje. Para evitar esto, asegúrate de enjuagar los envases con agua y, si es necesario,
        utilizar un poco de detergente para eliminar cualquier resto.</p>

    <p class="texto-destacado">Otro error común es mezclar diferentes tipos de vidrio. No todos los vidrios son reciclables de la misma manera;
        por ejemplo, el vidrio de ventanas y los espejos no deben ir en el contenedor de reciclaje de botellas y
        frascos. Para evitar confusiones, es recomendable familiarizarse con las normativas locales sobre reciclaje de
        vidrio y clasificar los envases adecuadamente. Consulta la guía de reciclaje de tu localidad para saber qué
        tipos de vidrio son aceptables.</p>

    <p class="texto-destacado">Además, muchas personas tienden a reciclar objetos de vidrio que no son aptos para el proceso, como cristales de
        lámparas o cerámica vidriada. Es importante recordar que solo los envases de vidrio, como botellas y frascos,
        son generalmente aceptados. Para evitar este error, haz una lista de los productos de vidrio reciclables y
        mantenla a mano en tu cocina como referencia.</p>

    <p class="texto-destacado">Finalmente, otro error común es no prestar atención a la cantidad de vidrio que se recicla. Aunque es genial que
        quieras reciclar, el exceso de vidrio en el contenedor puede causar problemas en la recolección. Asegúrate de
        <strong>no sobrecargar</strong> el contenedor de reciclaje
    </p>
    <li><strong>Te dejamos algunos enlaces para:</strong></li>
    <ul><a href="https://www.bing.com/videos/riverview/relatedvideo?&q=proceso+de+reciclje+de+vidrio+paso+a+paso&&mid=9D4D053345FC8E12ECE89D4D053345FC8E12ECE8&&FORM=VRDGAR">
            Proceso de reciclaje del vidrio paso a paso</a></ul>
    <ul><a href="https://www.bing.com/videos/riverview/relatedvideo?&q=ideas+para+reciclar+botellas+de+vidrio&&mid=6D53CEF67A69ACC01C976D53CEF67A69ACC01C97&&FORM=VRDGAR">
            Ideas para reciclar botellas de vidrio</a></ul>
    <ul><a
            href="https://www.bing.com/videos/riverview/relatedvideo?q=C%c3%b3mo+Reciclar+Vidrio+en+Casa&&view=riverview&mmscn=mtsc&mid=1EA1ADA141E5980D0ADE1EA1ADA141E5980D0ADE&&aps=5&FORM=VMSOVR">
            ¿Cómose recicla el vidrio?</a></ul>
    <ul><a
            href="https://www.bing.com/videos/riverview/relatedvideo?q=C%c3%b3mo+Reciclar+Vidrio+en+Casa&&view=riverview&mmscn=mtsc&mid=8B2A99442AFE76A102E78B2A99442AFE76A102E7&&aps=53&FORM=VMSOVR">
            Aprende a reciclar vidrio: La cadena del reciclado del vidrio</a></ul>
    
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