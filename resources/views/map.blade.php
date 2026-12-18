<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Bird Watch</title>
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
<style>
  body { margin:0; font-family: system-ui, sans-serif; }
  #map { height: 70vh; width: 100%; }
  .bar { padding: 8px; display: flex; gap: 8px; flex-wrap: wrap; background:#f4f4f4; }
  .bar input, .bar button { padding: 8px; font-size: 16px; }
  @media (max-width: 600px) { #map { height: 60vh; } }
</style>
</head>
<body>
<div class="bar">
  <input id="search" type="text" placeholder="Search species...">
  <button id="near">Near me</button>
</div>
<div id="map"></div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
const map = L.map('map').setView([16.795, 96.160], 13);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
  attribution: '&copy; OpenStreetMap contributors'
}).addTo(map);

let markers = [];
async function load(q = '') {
  const res = await fetch('/api/sightings?q=' + encodeURIComponent(q));
  const data = await res.json();
  markers.forEach(m => map.removeLayer(m));
  markers = [];
  data.forEach(s => {
    const m = L.marker([s.lat, s.lng]).addTo(map);
    m.bindPopup(`<strong>${s.species}</strong><br>${s.notes ?? ''}`);
    markers.push(m);
  });
}
load();

document.getElementById('search').addEventListener('input', e => load(e.target.value));

document.getElementById('near').addEventListener('click', () => {
  if (!navigator.geolocation) return alert('Geolocation not supported');
  navigator.geolocation.getCurrentPosition(pos => {
    map.setView([pos.coords.latitude, pos.coords.longitude], 14);
    L.circleMarker([pos.coords.latitude, pos.coords.longitude], {radius:8}).addTo(map)
      .bindPopup('You are here');
  });
});
</script>
</body>
</html>