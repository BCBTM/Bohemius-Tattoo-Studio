var map = L.map('map').setView([26.049949, -98.25967], 19);

L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
    maxZoom: 19,
    attribution: '&copy; <a href="http://www.openstreetmap.org/copyright">OpenStreetMap</a>'
}).addTo(map);

var marker = L.marker([26.027585, -98.238105]).addTo(map);
marker.bindPopup("<b>Bohemius Tatto Studio</b><br>¡Ven a visitarnosS!.").openPopup();


map.on('click', onMapClick);

var popup = L.popup();

function onMapClick(e) {
    popup
        .setLatLng(e.latlng)
        .setContent("Aca ta la coordenada donde picaste vro 🔥🔥🔥 " + e.latlng.toString())
        .openOn(map);
}

map.on('click', onMapClick);