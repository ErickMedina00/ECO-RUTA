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
    <title>Tipos de Reciclaje</title>
</head>
<body>
    <?php include 'navbar1.php'; ?>
    
    <div class="seccion-contenido">
        <h2 class="titulo-principal">¿Qué es el reciclaje?</h2>

        <p class="texto-destacado">El reciclaje es el proceso de reincorporación a la cadena productiva de ciertos materiales usados y desechados.
        En otras palabras, es el proceso de dar nuevo uso a cierto tipo de desechos, que pasan a constituir materia
        prima para nuevas elaboraciones. Con esto se ahorra en materiales básicos, se ahorra en energía y se disminuye
        el impacto medioambiental de ambos productos (el nuevo y el reciclado).</p>

    <p class="texto-destacado">Los materiales que pueden reciclarse se conocen como reciclables, y suelen ser el vidrio, el papel, el cartón, la
        mayoría de los metales ferrosos y no ferrosos, ciertos tipos de plástico, las telas y textiles, las maderas y
        ciertos componentes electrónicos. Existen otros tipos de materiales que podrían también ser reciclables, pero no
        suelen serlo debido a que los altos costos del proceso y la gran dificultad técnica involucrada lo hacen poco
        rentable.</p>

    <p class="texto-destacado">El reciclaje es una forma de matizar o paliar la acumulación de materiales de desecho propios de la vida
        industrial y la sociedad de consumo. Es una de las principales formas de combatir la contaminación por
        acumulación de residuos físicos, que consiste en la dispersión de elementos sólidos en el entorno natural, donde
        su proceso de degradación se hace lento o a veces imposible, y donde su presencia además altera de manera
        impredecible la dinámica química y física del entorno.</p>

    <p class="texto-destacado">Un ejemplo de este tipo de contaminación ocurre con los desechos de vidrio, como las botellas, las cuales pueden
        actuar como una lupa y concentrar los rayos del sol sobre la vegetación seca del verano, y luego desencadenar
        incendios que a su vez contaminan la atmósfera y acaban con la vida local. Así, de disponer correctamente de
        dicho vidrio, se lo puede reinsertar en el circuito productivo, para ser fundido y vuelto a moldear en un nuevo
        recipiente útil.</p>

    <p class="texto-destacado">Los materiales reciclables y contenedores de reciclaje se identifican normalmente con el símbolo internacional
        del reciclaje: un triángulo conformado por tres flechas gruesas que se apuntan recíprocamente, inspirado en la
        célebre Banda de Moebius, y que remite a la perpetuación de la vida útil de los materiales.</p>

    <p class="texto-destacado">Reciclar en casa es fundamental para reducir el impacto ambiental y contribuir a la sostenibilidad. Al
        separar adecuadamente los residuos y reutilizar materiales, se minimiza la cantidad de desechos que terminan
        en vertederos, evitando así la contaminación del aire, suelo y agua. Además, el reciclaje ahorra recursos
        naturales y energía, lo que ayuda a conservar el medio ambiente y a reducir la necesidad de extraer y
        procesar nuevas materias primas.</p>

    <p>

           <h3 class="subtitulo">Materiales reciclables</h3>
        
        <div class="galeria-contenedor">
            <div class="tarjeta-imagen">
                <a href="vidrio.php">
                    <img src="imagenes/vidrio_reciclaje.jpeg" alt="Reciclaje del Vidrio">
                    <div class="tarjeta-contenido">
                        <p>Reciclaje del Vidrio</p>
                    </div>
                </a>
            </div>
            <div class="tarjeta-imagen">
                <a href="carton.php">
                    <img src="imagenes/cartones_amarrados.webp" alt="Reciclaje del Carton">
                    <div class="tarjeta-contenido">
                        <p>Reciclaje del Carton</p>
                    </div>
                </a>
            </div>
            <div class="tarjeta-imagen">
                <a href="plastico.php">
                    <img src="imagenes/botellas_reciclajee.avif" alt="Reciclaje del Plastico">
                    <div class="tarjeta-contenido">
                        <p>Reciclaje del Plastico</p>
                    </div>
                </a>
            </div>
        </div>
        
        <div class="lista-contenido">
            <p><strong class="texto-enfasis">Beneficios del reciclaje:</strong></p>
            <ul>
                <li>Ahorro de <strong>energía</strong> y recursos naturales</li>
                <li>Reducción de la <strong>contaminación</strong></li>
                <li>Disminución de <strong>residuos</strong> en vertederos</li>
                <li>Conservación del <strong>medio ambiente</strong></li>
            </ul>
        </div>
        
        <p class="texto-destacado">
            Para más información sobre cómo reciclar correctamente, visita nuestro 
            <a href="recomendaciones.php" class="enlace-destacado">apartado de recomendaciones</a>.
        </p>
        
        <img src="imagenes/ejemplo_contenido.jpg" alt="Ejemplo de contenido" class="imagen-contenido">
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