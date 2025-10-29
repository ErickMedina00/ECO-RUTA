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
   <title>Juegos y Actividades de Reciclaje</title>
</head>

<body>
   <header>
      <?php include 'navbar1.php'; ?>
   </header>
   
   <div class="seccion-contenido">
      <h2 class="titulo-principal">Juegos y actividades de reciclaje para niños</h2>

      <p class="texto-destacado">
         Enseñar a reciclar a edades tempranas es fundamental para que los más pequeños adquieran este hábito y lo practiquen
         a lo largo de su vida. Tanto en casa como en la escuela se pueden desarrollar actividades de reciclaje para niños a
         través de juegos, canciones o manualidades que les facilitan y les hacen más divertido el aprendizaje de las 3R.
      </p>
      
      <p class="texto-destacado">
         <strong class="texto-enfasis">Estos son algunos de los recursos educativos más originales y sencillos de utilizar:</strong>
      </p>
      
      <div class="lista-contenido">
         <div class="texto-destacado">
            <p><strong class="texto-enfasis">Dibujar los distintos contenedores de reciclaje</strong></p>
            <p>Es ideal para que los más chiquitines aprendan a diferenciar los cubos de basura (papel, vidrio, plástico, etc.). Al
            plasmarlos en un papel identifican, relacionan y retienen mejor sus formas, colores y usos.</p>
            
            <p><strong class="texto-enfasis">Crear juguetes con residuos</strong></p>
            <p>Con esta actividad se fomenta la reutilización. Además, los niños aprenden sobre las propiedades y las posibles
            aplicaciones de los materiales, y desarrollan su imaginación y creatividad fabricando marionetas con calcetines o
            casas con cajas de zapatos, por ejemplo.</p>
            
            <p><strong class="texto-enfasis">Premios por recuperar objetos reciclables</strong></p>
            <p>Las recompensas por cumplir objetivos predefinidos de reciclaje —como juntar una cantidad determinada de pilas o
            tapones— resultan efectivas, sobre todo, entre los niños algo más mayores.</p>
            
            <p><strong class="texto-enfasis">Videojuegos sobre reciclaje</strong></p>
            <p>Existen juegos para PC y dispositivos móviles que fomentan la sensibilidad medioambiental. También los puedes
            encontrar online buceando por Internet.</p>

            <p><strong class="texto-enfasis">Dibujos animados que promueven el reciclaje para niños</strong></p>
            <p>En YouTube hay capítulos de series de animación infantil, como Pispas o Everything's Rosie, que conciencian a los más
            pequeños sobre la importancia de reciclar.</p>

            <p><strong class="texto-enfasis">Cuentos sobre reciclaje para niños</strong></p>
            <p>Hay numerosas obras infantiles, como Capitán Verdeman (Ellie Bethel y Alexandra Colombo), Cuida tu planeta (Lauren
            Child) o ¿Por qué debo reciclar? (Jen Green) que, además de entretener e incentivar la lectura, fomentan el reciclaje
            entre los más pequeños.</p>
         </div>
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