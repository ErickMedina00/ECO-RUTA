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
    <title>Inicio - Administrador</title>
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
            background: linear-gradient(135deg, #1b5e20, #2e7d32);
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
            color: #c8e6c9;
        }
        .admin-actions {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            max-width: 800px;
            margin: 30px auto;
            padding: 0 20px;
        }
        .action-card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
        }
        .action-card:hover {
            transform: translateY(-5px);
        }
        .action-card h3 {
            color: #2E7D32;
            margin-bottom: 15px;
        }
        .action-card button {
            background: #2E7D32;
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            width: 100%;
        }
        .action-card button:hover {
            background: #1B5E20;
        }
    </style>
</head>
<body>
    <?php include 'navbar1.php'; ?>
    
    <div class="welcome-message">
        🎉 ¡Bienvenido Administrador: <span class="user-info"><?php echo $_SESSION['user_name']; ?></span> 🎉<br>
        <small>Tienes acceso completo al sistema de gestión sostenible</small>
    </div>

    <div class="admin-actions">
        <div class="action-card">
            <h3>👥 Registrar Usuarios</h3>
            <p>Agregar nuevos usuarios al sistema</p>
            <button onclick="location.href='admin_registro.php'">Registrar Usuario</button>
        </div>
        
        <div class="action-card">
            <h3>🗺️ Ver Mapa</h3>
            <p>Consultar rutas de recolección</p>
            <button onclick="changePage3()">Ir al Mapa</button>
        </div>
        
        <div class="action-card">
            <h3>💡 Recomendaciones</h3>
            <p>Ver tips de reciclaje</p>
            <button onclick="changePage1()">Ver Recomendaciones</button>
        </div>
        
        <div class="action-card">
            <h3>♻️ Tipos de Reciclaje</h3>
            <p>Información sobre reciclaje</p>
            <button onclick="changePage2()">Ver Reciclaje</button>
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