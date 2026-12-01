
document.addEventListener('DOMContentLoaded', function () {

    const mapElement = document.getElementById('mapping-map');

    if (!mapElement || typeof L === 'undefined') {
        return;
    }

    const lat = mapElement.dataset.lat;
    const lng = mapElement.dataset.lng;

    // Crear el mapa.
    const map = L.map('mapping-map');

    // Cargar OpenStreetMap.
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors',
        maxZoom: 19
    }).addTo(map);

    // Si estamos en una ficha individual.
    if (lat && lng) {

        const latitude = parseFloat(lat);
        const longitude = parseFloat(lng);

        map.setView([latitude, longitude], 16);

        L.marker([latitude, longitude])
            .addTo(map)
            .bindPopup('<strong>' + mapElement.dataset.title + '</strong>')
            .openPopup();

    } else {

        // Si estamos en la página de inicio.
        const monumento = L.marker([
            29.015981,
            -13.615523
        ]).addTo(map);

        monumento.bindPopup(
            '<strong>Monumento al Campesino</strong><br>' +
            'Cultura y tradición de Lanzarote.'
        );

        const casa = L.marker([
            28.99801,
            -13.61867
        ]).addTo(map);

        casa.bindPopup(
            '<strong>Casa Mayor Guerra</strong><br>' +
            'Patrimonio histórico de San Bartolomé.'
        );

        map.setView([29.0065, -13.6170], 13);
    }

});
