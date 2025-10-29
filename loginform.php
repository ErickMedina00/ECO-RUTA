<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ECO-RUTA</title>
    <link rel="stylesheet" href="css/styleLoginRegister.css">
</head>
<body>
    <header>
        <h1>ECO – RUTA</h1>
        <img src="imagenes/camionBasura.png" alt="Camión de basura" class="camion">
    </header>

    <section id="descripcion">
        <p>
            SOMOS UN SITIO WEB EN DONDE PUEDES APOYARTE PARA UBICAR EL CAMIÓN DE RECOLECCIÓN 
            DE BASURA, PUNTOS DE RECOLECCIÓN Y TAMBIÉN PODRÁS ENCONTRAR DIFERENTES TIPS PARA RECICLAR
        </p>
    </section>
    
    <main>
        <img src="imagenes/bote.png" alt="Bote ecológico" class="bote">
        
        <div id="login">
            <h2>INICIAR SESIÓN</h2>
            <?php if(isset($_GET['error']) && $_GET['error'] == 1): ?>
                <div style="color: red; margin-bottom: 15px;">Email o contraseña incorrectos</div>
            <?php endif; ?>
            
            <form action="loginauth.php" method="post">
                <label for="email">INTRODUCE TU EMAIL</label>
                <input type="email" name="email" id="email" required><br>
                
                <label for="password">CONTRASEÑA</label>
                <input type="password" name="password" id="password" required><br>
                
                <hr>
                <input type="submit" name="btnLogin" value="Iniciar Sesión">
            </form>
            
            <button onclick="location.href='mapaInicial.php'" 
                    style="margin-top: 10px; background: #666; width: 100%; padding: 10px; border: none; color: white; border-radius: 5px; cursor: pointer;">
                Volver al Mapa Público
            </button>
        </div>
    </main>

<footer>
    <p>¿No tienes una cuenta? <a href="registro.php">Regístrate</a></p>
</footer>
</body>
</html>