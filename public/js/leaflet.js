import { LeafletMap, TileLayer, Marker, Circle } from 'leaflet';

const libraryCoords = [38.0415, 23.8166];

const map = new LeafletMap('map', { scrollWheelZoom: false }).setView(libraryCoords, 15);

new TileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
    maxZoom: 19,
    attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
}).addTo(map);

new Marker(libraryCoords).addTo(map)
    .bindPopup("<strong>Metro Library</strong><br>Sorou 74, Marousi")
    .openPopup();

// Only locate user on explicit button click
document.getElementById('locate-btn').addEventListener('click', () => {
    map.locate({ setView: true, maxZoom: 15 });
});

map.on('locationfound', (e) => {
    const actualAccuracy = Math.round(e.accuracy);
    // Cap the visual circle at 500 meters maximum
    const displayRadius = Math.min(actualAccuracy, 500); 

    new Marker(e.latlng).addTo(map)
        .bindPopup(`You are within ${displayRadius} meters of this point`)
        .openPopup();

    new Circle(e.latlng, { radius: displayRadius }).addTo(map);
});

map.on('locationerror', () => {
    console.warn('Location access unavailable or declined.');
});