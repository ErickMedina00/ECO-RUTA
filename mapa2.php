<?php
session_start();
if (!isset($_SESSION['user_name'])) {
    header("Location: loginform.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>♻️ ECO-RUTA</title>
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.7.1/dist/leaflet.css" />
  <link rel="stylesheet" href="css/styleSesionInicio.css">
</head>
<body>
  <header>
    <?php include 'navbar1.php'; ?>
  </header>

  <main>
        <img src="imagenes/camionBasura.png" alt="Camión de basura" class="camion izquierda">
        
        <section id="buscador">
            <h1>Busca Tu Colonia Para Mostrar La Ruta Del Camion</h1>

            <div>
                <div class="controls-row">
                    <label>Colonia:</label>
                    <select id="route-selector">
                        <option value="">Selecciona una ruta</option>
                        <option value="chapultepec">Chapultepec</option>
                        <option value="lomas">Lomas de Guadalupe</option>
                        <option value="horacio teran">Horacio Teran</option>
                        <option value="2 de octubre y huertas">La 2 De Octubre y huertas San Javier</option>
                        <option value="brisas">Las Brisas</option>
                        <option value="mainero">La Mainero</option>
                        <option value="villas del carmen">Villas Del Carmen</option>
                    </select>

                    <button id="search-route">Buscar ruta</button>
                </div>

                <div id="error-message" class="error"></div>

                <div id="map"></div>
                    <div id="route-info" class="route-info">
                    <h3>Información de Recolección</h3>
                    <div class="info-row">
                        <span class="info-label">Horario:</span>
                        <span id="horario-info" class="info-value"></span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Días:</span>
                        <span id="dias-info" class="info-value"></span>
                    </div>
                </div>
            </div>
        </section>

        <img src="imagenes/camionBasura.png" alt="Camión de basura" class="camion derecha">
    </main>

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
    </script>

    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
    <script>
        const map = L.map('map').setView([23.7369, -99.1411], 13);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
        }).addTo(map);

        let currentPolyline = null;
        let routesData = {};

        function showError(message) {
            const errorDiv = document.getElementById('error-message');
            errorDiv.textContent = message;
            errorDiv.style.display = 'block';
        }

        function hideError() {
            const errorDiv = document.getElementById('error-message');
            errorDiv.style.display = 'none';
        }

        async function loadRoutes() {
            try {
                const response = await fetch('routes.json');
                if (!response.ok) throw new Error('No se pudo cargar el archivo de rutas.');
                routesData = await response.json();
                hideError();
            } catch (error) {
                showError('Error cargando rutas: ' + error.message);
            }
        }

        function showRoute(routeName) {
            if (currentPolyline) {
                map.removeLayer(currentPolyline);
                currentPolyline = null;
            }

            map.eachLayer((layer) => {
                if (layer instanceof L.Marker) {
                    map.removeLayer(layer);
                }
            });

            const selectedRoute = routesData[routeName];

            if (selectedRoute) {
                currentPolyline = L.polyline(selectedRoute.coordenadas, { color: 'red' }).addTo(map);
                map.fitBounds(currentPolyline.getBounds());

                if (selectedRoute.coordenadas.length > 0) {
                    const startPoint = selectedRoute.coordenadas[0];
                    L.marker(startPoint, {
                        icon: L.divIcon({
                            className: 'start-marker',
                            html: '🟢 INICIO',
                            iconSize: [80, 20],
                            iconAnchor: [40, 10]
                        })
                    }).addTo(map);

                    const endPoint = selectedRoute.coordenadas[selectedRoute.coordenadas.length - 1];
                    L.marker(endPoint, {
                        icon: L.divIcon({
                            className: 'end-marker',
                            html: '🔴 FIN',
                            iconSize: [60, 20],
                            iconAnchor: [30, 10]
                        })
                    }).addTo(map);
                }

                document.getElementById('horario-info').textContent = selectedRoute.horario;
                document.getElementById('dias-info').textContent = selectedRoute.dias.join(', ');
                document.getElementById('route-info').style.display = 'block';
                hideError();
            } else {
                showError('Ruta no encontrada: ' + routeName);
                document.getElementById('route-info').style.display = 'none';
            }
        }

        function searchRoute() {
            const selectedRoute = document.getElementById('route-selector').value;
            if (selectedRoute) {
                showRoute(selectedRoute);
            } else {
                showError('Por favor selecciona una colonia');
                document.getElementById('route-info').style.display = 'none';
            }
        }

        async function initApp() {
            await loadRoutes();
            document.getElementById('search-route').addEventListener('click', searchRoute);
        }

        document.addEventListener('DOMContentLoaded', initApp);
    </script>
</body>
</html>