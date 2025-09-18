<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    echo '<script>location.href = "login.php";</script>';
    exit;
}

$username = $_SESSION['username'];
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Map Clone - Homepage</title>
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet-routing-machine/dist/leaflet-routing-machine.css" />
    <style>
        /* Internal CSS - Beautiful, real-looking, amazing with different colors */
        body { font-family: 'Arial', sans-serif; margin: 0; padding: 0; background: #f0f4ff; color: #333; }
        #header { background: linear-gradient(135deg, #4a90e2, #007aff); color: white; padding: 15px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        #header h1 { margin: 0; font-size: 24px; }
        #header button { background: #ff3b30; color: white; border: none; padding: 10px 20px; border-radius: 8px; cursor: pointer; transition: background 0.3s; }
        #header button:hover { background: #d0021b; }
        .main { display: flex; height: calc(100vh - 60px); }
        #sidebar { width: 300px; background: white; padding: 20px; box-shadow: 2px 0 10px rgba(0,0,0,0.1); overflow-y: auto; }
        #sidebar h2 { color: #4a90e2; }
        #search-form, #directions-form { margin-bottom: 20px; }
        input, button { width: 100%; margin: 10px 0; padding: 12px; border: 1px solid #ccc; border-radius: 8px; font-size: 16px; box-sizing: border-box; }
        button { background: linear-gradient(135deg, #7ed321, #417505); color: white; cursor: pointer; transition: transform 0.3s; }
        button:hover { transform: scale(1.02); }
        #favorites-list { list-style: none; padding: 0; }
        #favorites-list li { background: #e9f7ff; margin: 10px 0; padding: 10px; border-radius: 8px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 5px rgba(0,0,0,0.05); }
        #favorites-list li button { background: #ff9500; width: auto; padding: 5px 10px; font-size: 14px; }
        #map { flex: 1; height: 100%; }
        @media (max-width: 768px) { .main { flex-direction: column; } #sidebar { width: 100%; height: auto; } #map { height: 60vh; } }
    </style>
</head>
<body>
    <div id="header">
        <h1>Welcome, <?php echo $username; ?> - Interactive Map</h1>
        <button onclick="logout()">Logout</button>
    </div>
    <div class="main">
        <div id="sidebar">
            <h2>Location Search</h2>
            <form id="search-form">
                <input type="text" id="search-input" placeholder="Search location...">
                <button type="submit">Search</button>
            </form>
            <h2>Get Directions</h2>
            <form id="directions-form">
                <input type="text" id="start-input" placeholder="Starting point...">
                <input type="text" id="end-input" placeholder="Destination...">
                <button type="submit">Get Directions</button>
            </form>
            <h2>Favorites</h2>
            <ul id="favorites-list"></ul>
        </div>
        <div id="map"></div>
    </div>
    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
    <script src="https://unpkg.com/leaflet-routing-machine/dist/leaflet-routing-machine.js"></script>
    <script>
        // Internal JS - No separate file, fully functional with map interactions
        var map = L.map('map').setView([51.505, -0.09], 13);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; <a href="http://www.openstreetmap.org/copyright">OpenStreetMap</a>'
        }).addTo(map);

        var routingControl = null;  // For directions

        // Location Search
        document.getElementById('search-form').addEventListener('submit', async (e) => {
            e.preventDefault();
            const query = document.getElementById('search-input').value;
            const response = await fetch(`https://nominatim.openstreetmap.org/search?format=json&limit=1&q=${encodeURIComponent(query)}`);
            const data = await response.json();
            if (data.length > 0) {
                const loc = data[0];
                map.setView([loc.lat, loc.lon], 15);
                L.marker([loc.lat, loc.lon]).addTo(map).bindPopup(loc.display_name).openPopup();
            } else {
                alert('Location not found');
            }
        });

        // Directions
        document.getElementById('directions-form').addEventListener('submit', async (e) => {
            e.preventDefault();
            const start = document.getElementById('start-input').value;
            const end = document.getElementById('end-input').value;

            const startRes = await fetch(`https://nominatim.openstreetmap.org/search?format=json&limit=1&q=${encodeURIComponent(start)}`);
            const startData = await startRes.json();
            const endRes = await fetch(`https://nominatim.openstreetmap.org/search?format=json&limit=1&q=${encodeURIComponent(end)}`);
            const endData = await endRes.json();

            if (startData.length > 0 && endData.length > 0) {
                const startLoc = startData[0];
                const endLoc = endData[0];

                if (routingControl) {
                    map.removeControl(routingControl);
                }
                routingControl = L.Routing.control({
                    waypoints: [
                        L.latLng(startLoc.lat, startLoc.lon),
                        L.latLng(endLoc.lat, endLoc.lon)
                    ],
                    routeWhileDragging: true,
                    lineOptions: { styles: [{ color: '#007aff', weight: 5 }] }  // Beautiful blue route
                }).addTo(map);
            } else {
                alert('One or both locations not found');
            }
        });

        // Marker and Pin System - Click to add pin and save
        map.on('click', (e) => {
            const name = prompt('Enter name for this location:');
            if (name) {
                L.marker(e.latlng).addTo(map).bindPopup(name).openPopup();
                saveFavorite(name, e.latlng.lat, e.latlng.lng);
            }
        });

        // Save favorite via AJAX
        async function saveFavorite(name, lat, lng) {
            const response = await fetch('save_favorite.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ name, lat, lng })
            });
            if (response.ok) {
                loadFavorites();
            } else {
                alert('Error saving favorite');
            }
        }

        // Load favorites
        async function loadFavorites() {
            const response = await fetch('get_favorites.php');
            const favorites = await response.json();
            const list = document.getElementById('favorites-list');
            list.innerHTML = '';
            favorites.forEach(fav => {
                const li = document.createElement('li');
                li.innerHTML = `${fav.name} <button onclick="goToFavorite(${fav.lat}, ${fav.lng})">Go</button> <button onclick="deleteFavorite(${fav.id})">Delete</button>`;
                list.appendChild(li);
            });
        }

        // Go to favorite
        function goToFavorite(lat, lng) {
            map.setView([lat, lng], 15);
            L.marker([lat, lng]).addTo(map).openPopup();
        }

        // Delete favorite
        async function deleteFavorite(id) {
            const response = await fetch('delete_favorite.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ id })
            });
            if (response.ok) {
                loadFavorites();
            }
        }

        // Logout
        function logout() {
            location.href = 'logout.php';
        }

        // Initial load
        loadFavorites();
    </script>
</body>
</html>