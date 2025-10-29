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
    <title>ECO-RUTA</title>
</head>
<body>
    <?php include 'navbar1.php'; ?>
    
    <div class="seccion-contenido">
        <h2 class="titulo-principal">Importancia del reciclaje en casa</h2>

        <h3 class="subtitulo">Diez recomendaciones para reciclar en casa:</h3>

        <div class="lista-contenido">
            <div class="texto-destacado">
                <p><strong class="texto-enfasis">1. Compra productos adecuados</strong></p>
                <p>Nuestro medio ambiente agradece que los envases de los productos sean los menos perjudiciales.</p>

                <p><strong class="texto-enfasis">2. Haz del reciclaje un juego entre los más pequeños</strong></p>
                <p>De esta manera aprenderán a reciclar divirtiéndose.</p>

                <p><strong class="texto-enfasis">3. Separa los envases adecuadamente</strong></p>
                <p>Al contenedor amarillo va el plástico, las latas y los briks, al azul el papel y el cartón, y al verde el vidrio.</p>

                <p><strong class="texto-enfasis">4. Cuando arrojes cartón pliégalo</strong></p>
                <p>Ahorrarás espacio, es más cómodo a la hora de transportarlo y no lo dejes fuera del contenedor.</p>

                <p><strong class="texto-enfasis">5. Conoce que contenedor es el idóneo para cada envase</strong></p>
                <p>Tira las botellas de plástico, los refrescos y las conservas al contenedor amarillo.</p>

                <p><strong class="texto-enfasis">6. Ojo con los briks</strong></p>
                <p>Recuerda que los briks van al contenedor amarillo, no al azul.</p>

                <p><strong class="texto-enfasis">7. Reutiliza las bolsas de plástico tanto como puedas</strong></p>
                <p>Luego, úsala como bolsa de basura para llevar los envases al contenedor amarillo.</p>

                <p><strong class="texto-enfasis">8. Los aparatos eléctricos, las bombillas, las baterías, los restos de pintura, las radiografías…</strong></p>
                <p>Son residuos especiales que deben llevarse al punto limpio.</p>

                <p><strong class="texto-enfasis">9. Nunca tires el aceite usado por el fregadero</strong></p>
                <p>Reutilízalo y después llévalo a un punto limpio. Sólo un litro de aceite puede contaminar hasta 1.000 litros de agua.</p>

                <p><strong class="texto-enfasis">10. Separa en casa para reciclar más tarde</strong></p>
                <p>Hazlo según el material del envase. Existen cubos o contenedores adaptados para cada casa y espacio.</p>
            </div>
        </div>

        <p class="texto-destacado">
            Recuerda que el reciclaje es beneficioso para nuestro medio ambiente. Contribuye al ahorro de materias primas, energía, agua y reducción de emisiones de gases de efecto invernadero.
        </p>

        <div class="lista-contenido">
            <h3 class="subtitulo">En la escuela</h3>
            <ul>
                <li>Separa los residuos inorgánicos reciclables en forma independiente y disminuye su volumen aplastando las latas de aluminio, botellas de plástico y tetrapack, esto facilita su reaprovechamiento.</li>
                <li>Participa en programas escolares de acopio de envases de PET y aluminio.</li>
                <li>Recuerda que no hay que introducir ningún residuo a las botellas de PET para que puedan ser recicladas.</li>
                <li>Lleva alimentos frescos y saludables en tu lonchera con agua natural en un cilindro y evita la comida chatarra y bebidas embotelladas.</li>
                <li>Reutiliza al máximo todos los artículos o productos antes de deshacerte de ellos. Por ejemplo, usa las hojas de papel por ambos lados; transforma las latas en lapiceros, joyeros o macetas. ¡Dale vuelo a tu imaginación! Desecha sólo lo que ya no se pueda volver a usar. Con los residuos orgánicos se puede producir composta, que sirve como abono natural para las áreas verdes de tu escuela.</li>
            </ul>
        </div>

        <div class="lista-contenido">
            <h3 class="subtitulo">En la calle</h3>
            <ul>
                <li>No tires basura en las calles y avenidas, provocas contaminación, fauna nociva e inundaciones en temporada de lluvias.</li>
                <li>No quemes basura, hojas y otros objetos, no hagas fogatas en bosques o en plena Ciudad, puedes provocar daños serios a la naturaleza y contaminación del medio ambiente.</li>
            </ul>
        </div>

        <div class="lista-contenido">
            <h3 class="subtitulo">Consumo responsable</h3>
            <ul>
                <li>Consume sólo lo que necesitas y agota la vida útil de los productos. Recuerda: reduce, reutiliza y recicla.</li>
                <li>Evita consumir productos con envases no reciclables, o que tengan demasiadas envolturas.</li>
                <li>Reduce al mínimo el uso de productos desechables y elige envases retornables.</li>
                <li>Utiliza bolsas reusables elaboradas con zacate, algodón o nylon para realizar tus compras.</li>
                <li>Junto con tus familiares, amigos y vecinos, organiza grupos para intercambiar lo que ya no utilices.</li>
                <li>Utiliza los botes de leche, los envases de café u otros contenedores para almacenar pintura, limpiadores u otras provisiones y almacénalos fuera del alcance de los niños y animales.</li>
                <li>Al escoger materiales para mejorar o renovar tu casa, trata de comprar productos reciclados y de buena calidad.</li>
                <li>Reduce la cantidad de residuos que generas. Prefiere lavar que desechar.</li>
                <li>Aunque un gran número de empaques de plástico son reciclables, elige mejor empaques naturales como el papel, cartón o vidrio.</li>
                <li>Reutiliza los envases de vidrio para realizar algunas manualidades, por ejemplo, floreros.</li>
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