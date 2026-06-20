<?php
session_start();
// Path fix: login.php is now in auth/ folder
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>EVO | Add Station</title>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin=""/>
    <style>
        :root { --accent-red: #E23E57; --dark-bg: #111111; }
        body { font-family: 'Segoe UI', sans-serif; background: #F8F9FA; display: flex; margin: 0; }
        .sidebar { width: 260px; height: 100vh; background: var(--dark-bg); color: white; padding: 20px; position: fixed; }
        .main-content { margin-left: 280px; padding: 40px; width: 100%; max-width: 800px; }
        
        .form-card { background: white; padding: 30px; border-radius: 15px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 8px; font-weight: bold; color: #333; }
        input, select { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; box-sizing: border-box; }
        
        .btn-submit { background: var(--dark-bg); color: white; padding: 15px 30px; border: none; border-radius: 8px; cursor: pointer; font-weight: bold; transition: 0.3s; }
        .btn-submit:hover { background: var(--accent-red); }
        .back-link { color: var(--accent-red); text-decoration: none; font-size: 0.9rem; display: inline-block; margin-top: 20px; }
        #map { height: 350px; width: 100%; margin-bottom: 20px; border-radius: 8px; border: 1px solid #ddd; z-index: 1; }
    </style>
</head>
<body>

    <?php include 'sidebar.php'; ?>

    <div class="main-content">
        <h1>Register New Charging Station</h1>
        <p style="color: #666;">Enter the physical details of the EV Charging site.</p>

        <div class="form-card">
            <form action="../db/add_station_logic.php" method="POST">
                <div class="form-group">
                    <label>Station Location Name</label>
                    <input type="text" name="location" placeholder="e.g. Aeon Mall Bandaraya Melaka" required>
                </div>

                <div class="form-group">
                    <label>Operational Status</label>
                    <select name="status" required>
                        <option value="Active">Active / Online</option>
                        <option value="Inactive">Inactive / Offline</option>
                        <option value="Maintenance">Under Maintenance</option>
                    </select>
                </div>

                <label>Select Location on Map</label>
                <div id="map"></div>

                <div style="display: flex; gap: 20px;">
                    <div class="form-group" style="flex: 1;">
                        <label>Latitude</label>
                        <input type="text" id="lat_input" name="latitude" placeholder="e.g. 2.2243" required readonly style="background: #f9f9f9; cursor: not-allowed;">
                    </div>
                    <div class="form-group" style="flex: 1;">
                        <label>Longitude</label>
                        <input type="text" id="lng_input" name="longitude" placeholder="e.g. 102.2492" required readonly style="background: #f9f9f9; cursor: not-allowed;">
                    </div>
                </div>

                <button type="submit" class="btn-submit">Save Station</button>
            </form>
        </div>
        <a href="manage_stations.php" class="back-link">View All Stations</a>
    </div>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
    <script>
        // Initialize the map centered on Melaka
        var map = L.map('map').setView([2.1896, 102.2501], 11);

        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap'
        }).addTo(map);

        var marker;

        map.on('click', function(e) {
            document.getElementById('lat_input').value = e.latlng.lat.toFixed(6);
            document.getElementById('lng_input').value = e.latlng.lng.toFixed(6);

            if (marker) {
                marker.setLatLng(e.latlng);
            } else {
                marker = L.marker(e.latlng).addTo(map);
            }
        });
    </script>
</body>
</html>