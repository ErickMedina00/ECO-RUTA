<?php
session_start();
if (!isset($_SESSION['user_name']) || $_SESSION['role_id'] != 2) {
    header("Location: loginform.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/styleSesionInicio.css">
    <link rel="stylesheet" href="css/style.css">
    <title>Inicio - Usuario</title>
    <style>
        body::before {
            content: "";
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: url("imagenes/imagen2.webp");
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            z-index: -1;
            opacity: 0.6;
            filter: brightness(0.8);
        }
        .welcome-message {
            background: linear-gradient(135deg, #1565c0, #1976d2);
            color: white;
            padding: 15px 25px;
            border-radius: 10px;
            margin: 20px auto;
            text-align: center;
            max-width: 600px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            font-size: 1.2em;
        }
        .user-info {
            font-weight: bold;
            color: #bbdefb;
        }
    </style>
</head>
<body>
    <?php include 'navbar1.php'; ?>
    
    <div class="welcome-message">
        👋 ¡Bienvenido Invitado: <span class="user-info"><?php echo $_SESSION['user_name']; ?></span> 👋<br>
        <small>Explora nuestro contenido sobre sostenibilidad y cuidado ambiental</small>
    </div>
    <div class="contenedor-principal">
        <h1 class="titulo-principal">Ventajas de la Buena Recolección de Basura y el Reciclaje</h1>
        
        <div class="seccion-contenido">
            <img src="https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80" alt="Persona reciclando plástico" class="imagen-contenido">
            
            <p class="texto-destacado">La correcta gestión de residuos y el reciclaje son fundamentales para construir un futuro sostenible. Estas prácticas no solo benefician al medio ambiente, sino que también tienen impactos positivos en la economía y la sociedad en general.</p>
            
            <h2 class="subtitulo">Ventajas Ambientales</h2>
            
            <div class="lista-contenido">
                <ul>
                    <li><strong>Conservación de recursos naturales:</strong> El reciclaje reduce la necesidad de extraer nuevas materias primas, preservando bosques, minerales y fuentes de agua.</li>
                    <li><strong>Reducción de la contaminación:</strong> Al reciclar, disminuimos la cantidad de residuos que terminan en vertederos o incineradoras, reduciendo la emisión de gases de efecto invernadero.</li>
                    <li><strong>Protección de ecosistemas:</strong> La correcta disposición de residuos evita que contaminantes lleguen a ríos, mares y suelos, protegiendo la biodiversidad.</li>
                    <li><strong>Ahorro de energía:</strong> Fabricar productos con materiales reciclados consume menos energía que producirlos desde cero.</li>
                </ul>
            </div>
            
            <h2 class="subtitulo">Ventajas Económicas</h2>
            
            <div class="lista-contenido">
                <ul>
                    <li><strong>Creación de empleo:</strong> La industria del reciclaje genera puestos de trabajo en recolección, procesamiento y fabricación de nuevos productos.</li>
                    <li><strong>Ahorro en costos de gestión:</strong> Reducir la cantidad de residuos que van a vertederos disminuye los costos municipales de gestión de basura.</li>
                    <li><strong>Desarrollo de nuevos mercados:</strong> Los materiales reciclados crean oportunidades para industrias innovadoras y sostenibles.</li>
                    <li><strong>Reducción de importaciones:</strong> Al reciclar materiales localmente, disminuye la dependencia de importaciones de materias primas.</li>
                </ul>
            </div>
            
            <h2 class="subtitulo">Ventajas Sociales</h2>
            
            <div class="lista-contenido">
                <ul>
                    <li><strong>Mejora de la salud pública:</strong> La correcta gestión de residuos reduce la proliferación de enfermedades transmitidas por vectores como roedores e insectos.</li>
                    <li><strong>Conciencia ambiental:</strong> Fomenta una cultura de responsabilidad y cuidado del medio ambiente en la comunidad.</li>
                    <li><strong>Espacios más limpios:</strong> Calles y espacios públicos libres de basura mejoran la calidad de vida y el bienestar de los ciudadanos.</li>
                    <li><strong>Participación comunitaria:</strong> Los programas de reciclaje pueden unir a las comunidades en torno a objetivos comunes.</li>
                </ul>
            </div>
            
            <p class="texto-destacado">Cada pequeño esfuerzo cuenta. Separar correctamente los residuos, reducir nuestro consumo y reutilizar productos son acciones que, multiplicadas por millones de personas, pueden generar un impacto significativo en la preservación de nuestro planeta.</p>
            
            <div class="llamada-accion">
                <h2 class="subtitulo">¿Quieres ver las rutas de recolección?</h2>
                <p class="texto-destacado">Entra a las 3 rallitas y accede al mapa para conocer las rutas de recolección en tu zona y los puntos limpios más cercanos.</p>
            </div>
        </div>
        
        <h2 class="titulo-principal">Galería de Ejemplos</h2>
        
        <div class="galeria-contenedor">
            <div class="tarjeta-imagen">
                <img src="imagenes/separacion_correcta.jpg" alt="Contenedores de reciclaje">
                <div class="tarjeta-contenido">
                    <p>Separación correcta de residuos</p>
                </div>
            </div>
            
            <div class="tarjeta-imagen">
                <img src="imagenes/planta_reciclaje.jpg" alt="Planta de reciclaje">
                <div class="tarjeta-contenido">
                    <p>Procesamiento en plantas de reciclaje</p>
                </div>
            </div>
            
            <div class="tarjeta-imagen">
                <img src="imagenes/llantas_plantas.jpg" alt="Productos reciclados">
                <div class="tarjeta-contenido">
                    <p>Productos fabricados con materiales reciclados</p>
                </div>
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