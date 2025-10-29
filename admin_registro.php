<?php
session_start();
if (!isset($_SESSION['user_name']) || $_SESSION['role_id'] != 1) {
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
    <title>Registrar Usuarios - Administrador</title>
    <style>
        .registro-container {
            max-width: 600px;
            margin: 20px auto;
            padding: 20px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        
        .form-group {
            margin-bottom: 15px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #2E7D32;
        }
        
        .form-group input, .form-group select {
            width: 100%;
            padding: 10px;
            border: 2px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
        }
        
        .form-group input:focus, .form-group select:focus {
            border-color: #2E7D32;
            outline: none;
        }
        
        .btn-registrar {
            background: #2E7D32;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            width: 100%;
        }
        
        .btn-registrar:hover {
            background: #1B5E20;
        }
        
        .message {
            padding: 10px;
            margin: 10px 0;
            border-radius: 5px;
            text-align: center;
        }
        
        .success {
            background: #e6ffe6;
            color: #2E7D32;
            border: 1px solid #2E7D32;
        }
        
        .error {
            background: #ffe6e6;
            color: #d32f2f;
            border: 1px solid #d32f2f;
        }
    </style>
</head>
<body>
    <?php include 'navbar1.php'; ?>
    
    <div class="registro-container">
        <h2>🔧 Registrar Nuevo Usuario</h2>
        
        <?php if(isset($_GET['success'])): ?>
            <div class="message success">
                ✅ Usuario registrado exitosamente
            </div>
        <?php endif; ?>
        
        <?php if(isset($_GET['error'])): ?>
            <div class="message error">
                ❌ Error: 
                <?php 
                switch($_GET['error']) {
                    case 'email_exists': echo 'El email ya está registrado'; break;
                    case 'empty_fields': echo 'Todos los campos son obligatorios'; break;
                    case 'password_mismatch': echo 'Las contraseñas no coinciden'; break;
                    default: echo 'Error en el registro';
                }
                ?>
            </div>
        <?php endif; ?>
        
        <form action="procesar_registro_admin.php" method="post">
            <div class="form-group">
                <label for="name">Nombre Completo</label>
                <input type="text" name="name" id="name" required>
            </div>
            
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" name="email" id="email" required>
            </div>
            
            <div class="form-group">
                <label for="password">Contraseña</label>
                <input type="password" name="password" id="password" required>
            </div>
            
            <div class="form-group">
                <label for="confirm_password">Confirmar Contraseña</label>
                <input type="password" name="confirm_password" id="confirm_password" required>
            </div>
            
            <div class="form-group">
                <label for="role">Tipo de Usuario</label>
                <select name="role" id="role" required>
                    <option value="2">Usuario Normal</option>
                    <option value="1">Administrador</option>
                    <option value="3">Conductor</option>
                </select>
            </div>
            
            <button type="submit" class="btn-registrar" name="btnRegisterAdmin">
                📝 Registrar Usuario
            </button>
        </form>
        
        <div style="margin-top: 20px; text-align: center;">
            <button onclick="location.href='admin.php'" 
                    style="background: #666; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer;">
                ← Volver al Panel
            </button>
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