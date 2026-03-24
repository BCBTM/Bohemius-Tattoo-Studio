document.addEventListener('DOMContentLoaded', function() {
var map = L.map('map').setView([26.049949, -98.25967], 19);

L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
    maxZoom: 19,
    attribution: '&copy; <a href="http://www.openstreetmap.org/copyright">OpenStreetMap</a>'
}).addTo(map);

var marker = L.marker([26.027585, -98.238105]).addTo(map);
marker.bindPopup("<b>Bohemius Tattoo Studio</b><br>¡Ven a visitarnos!.").openPopup();


    map.on('click', function(e) {
        L.popup()
            .setLatLng(e.latlng)
            .setContent("Este sitio tiene las siguientes coordenadas: " + e.latlng.toString())
            .openOn(map);
    });
});