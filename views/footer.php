<footer class="container-fluid bg-dark text-white py-3">
    <div class="container text-center">
        <p class="small text-white-50 mb-0">&copy; Metro Library</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script type="importmap">
    {
      "imports": {
        "leaflet": "https://cdn.jsdelivr.net/npm/leaflet@2.0.0-beta.4/dist/leaflet.js"
      },
      "integrity": {
        "https://cdn.jsdelivr.net/npm/leaflet@2.0.0-beta.4/dist/leaflet.js": "sha256-fRxwnl7F1oxlc3UchsWMQTaexLgt14hIMYKEjoeSdZ8="
      }
    }
  </script>

<script type="module">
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
        const radius = Math.round(e.accuracy);
        new Marker(e.latlng).addTo(map)
            .bindPopup(`You are within ${radius} meters of this point`)
            .openPopup();
        new Circle(e.latlng, { radius }).addTo(map);
    });

    map.on('locationerror', () => {
        console.warn('Location access unavailable or declined.');
    });
</script>
</body>

</html>