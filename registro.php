<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ECO-RUTA - Registro</title>
    <link rel="stylesheet" href="css/styleLoginRegister.css">
</head>
<body>
    <header>
        <h1>ECO – RUTA</h1>
        <img src="imagenes/camionBasura.png" alt="Camión de basura" class="camion">
    </header>

    <section id="descripcion">
        <p>
            REGÍSTRATE PARA ACCEDER A TODAS LAS FUNCIONES DE ECO-RUTA
        </p>
    </section>
    
    <main>
        <img src="imagenes/bote.png" alt="Bote ecológico" class="bote">
        
        <div id="login">
            <h2>CREAR CUENTA</h2>
            
            <?php if(isset($_GET['error'])): ?>
                <div style="color: red; margin-bottom: 15px; padding: 10px; background: #ffe6e6; border-radius: 5px;">
                    <?php 
                    switch($_GET['error']) {
                        case 'email_exists':
                            echo 'El email ya está registrado';
                            break;
                        case 'empty_fields':
                            echo 'Todos los campos son obligatorios';
                            break;
                        case 'password_mismatch':
                            echo 'Las contraseñas no coinciden';
                            break;
                        default:
                            echo 'Error en el registro';
                    }
                    ?>
                </div>
            <?php endif; ?>
            
            <?php if(isset($_GET['success'])): ?>
                <div style="color: green; margin-bottom: 15px; padding: 10px; background: #e6ffe6; border-radius: 5px;">
                    ¡Registro exitoso! Ahora puedes iniciar sesión.
                </div>
            <?php endif; ?>
            
            <form action="procesar_registro.php" method="post">
                <label for="name">NOMBRE COMPLETO</label>
                <input type="text" name="name" id="name" required><br>
                
                <label for="email">EMAIL</label>
                <input type="email" name="email" id="email" required><br>
                
                <label for="password">CONTRASEÑA</label>
                <input type="password" name="password" id="password" required><br>
                
                <label for="confirm_password">CONFIRMAR CONTRASEÑA</label>
                <input type="password" name="confirm_password" id="confirm_password" required><br>
                
                <hr>
                <input type="submit" name="btnRegister" value="Registrarse">
            </form>
            
            <button onclick="location.href='loginform.php'" 
                    style="margin-top: 10px; background: #666; width: 100%; padding: 10px; border: none; color: white; border-radius: 5px; cursor: pointer;">
                Volver al Login
            </button>
            
            <button onclick="location.href='mapaInicial.php'" 
                    style="margin-top: 5px; background: #444; width: 100%; padding: 10px; border: none; color: white; border-radius: 5px; cursor: pointer;">
                Volver al Mapa Público
            </button>
        </div>
    </main>

    <footer>
        <p>¿Ya tienes una cuenta? <a href="loginform.php">Inicia Sesión</a></p>
    </footer>
</body>
</html>