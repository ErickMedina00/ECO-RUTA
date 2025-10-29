<?php
// NO incluir session_start() aquí porque ya se llamó en la página principal
?>
<nav class="navbar">
    <div id="barraNav">
      <div id="logo">
        <h1>ECO - RUTA <?php echo isset($_SESSION['user_name']) ? '| Hola, ' . $_SESSION['user_name'] : ''; ?></h1>
      </div>
      <div id="contenedorHamburguesa">
        <div id="menuHamburguesa" onclick="toggleMenu()">☰</div>
      </div>
    </div>
</nav>
<nav id="menuLateral">
    <div class="opcion" onclick="changePage3()">MAPA</div>
    <div class="opcion" onclick="changePage1()">RECOMENDACIONES</div>
    <div class="opcion" onclick="changePage2()">RECICLAJE</div>
    <div class="opcion" onclick="changePage4()">JUEGOS</div>
    
    <?php if(isset($_SESSION['role_id']) && $_SESSION['role_id'] == 1): ?>
        <div class="opcion" style="margin-top: 20px; text-align: center;">
            <button onclick="location.href='admin.php'" 
                    style="background: #666; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; width: 100%;">
                ← Volver al Panel Admin
            </button>
        </div>
    <?php endif; ?>
    
    <form method="POST" action="logout.php" style="display: inline; width: 100%;">
        <button type="submit" id="btnCerrar" style="width: 100%; margin-top: 10px;">CERRAR SESIÓN</button>
    </form>
</nav>