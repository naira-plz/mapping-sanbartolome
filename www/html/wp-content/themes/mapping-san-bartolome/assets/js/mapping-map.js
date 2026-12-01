
document.addEventListener('DOMContentLoaded', function () {

    const mapElement = document.getElementById('mapping-map');

    if (!mapElement || typeof L === 'undefined') {
        return;
    }

    // Crear el mapa centrado en San Bartolomé
    const map = L.map('mapping-map').setView(
        [29.0065, -13.6170],
        13
    );

    // Añadir los mapas base de OpenStreetMap
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>',
        maxZoom: 19
    }).addTo(map);

    // Monumento al Campesino
    const monumento = L.marker([
        29.015981,
        -13.615523
    ]).addTo(map);

    monumento.bindPopup(
        '<strong>Monumento al Campesino</strong><br>' +
        'Un homenaje a la cultura agrícola de Lanzarote.'
    );

    // Casa Mayor Guerra
    const casa = L.marker([
        28.99801,
        -13.61867
    ]).addTo(map);

    casa.bindPopup(
        '<strong>Casa Mayor Guerra</strong><br>' +
        'Patrimonio histórico de San Bartolomé.'
    );

});
