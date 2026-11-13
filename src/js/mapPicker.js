// Importar Leaflet y sus estilos (asegúrate de que Webpack los procese)
import L from 'leaflet';
import 'leaflet/dist/leaflet.css';

// Configuración para que Webpack cargue correctamente los iconos de Leaflet por defecto
delete L.Icon.Default.prototype._getIconUrl;
L.Icon.Default.mergeOptions({
  iconRetinaUrl: require('leaflet/dist/images/marker-icon-2x.png'),
  iconUrl: require('leaflet/dist/images/marker-icon.png'),
  shadowUrl: require('leaflet/dist/images/marker-shadow.png'),
});

document.addEventListener('DOMContentLoaded', () => {
    // Buscar el contenedor del mapa en la vista de crear_evento.php
    const mapContainer = document.getElementById('map-picker');
    
    // Solo ejecutar si estamos en la página que tiene el mapa de creación
    if (mapContainer) {
        
        // Coordenadas centrales de Manzanillo, Colima
        const manzanilloCoords = [19.0535, -104.3160];
        
        // Inicializar el mapa
        const map = L.map('map-picker').setView(manzanilloCoords, 13);

        // Cargar los estilos visuales del mapa desde OpenStreetMap
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '© OpenStreetMap'
        }).addTo(map);

        // Variables para el marcador y los inputs ocultos
        let marker = null;
        const latInput = document.getElementById('lat');
        const lngInput = document.getElementById('lng');

        // Escuchar el evento de clic en el mapa
        map.on('click', function(e) {
            const lat = e.latlng.lat;
            const lng = e.latlng.lng;

            // Actualizar los inputs ocultos del formulario
            latInput.value = lat;
            lngInput.value = lng;

            // Si el marcador ya existe, solo cambiar su posición
            if (marker) {
                marker.setLatLng(e.latlng);
            } else {
                // Si no existe, crear un nuevo marcador con la opción de ser arrastrable
                marker = L.marker(e.latlng, { draggable: true }).addTo(map);
                
                // Si el usuario arrastra el marcador para ser más preciso, actualizar las coordenadas
                marker.on('dragend', function() {
                    const position = marker.getLatLng();
                    latInput.value = position.lat;
                    lngInput.value = position.lng;
                });
            }
        });
    }
});