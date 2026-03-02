@extends('layouts.app')

@section('header', 'Real-time Tracking')

@section('content')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

<div class="h-full w-full relative rounded-lg overflow-hidden border border-gray-700 shadow-2xl">
    <div id="map" class="h-full w-full z-0"></div>
    
    <!-- Floating Info Panel -->
    <div class="absolute top-4 right-4 z-[1000] w-80 bg-gray-800/90 backdrop-blur-md rounded-lg shadow-xl border border-gray-600 p-4 transition-transform translate-x-0" id="info-panel">
        <div class="flex justify-between items-center mb-2">
            <h3 class="font-bold text-white">Active Units</h3>
            <span class="bg-red-600 text-xs px-2 py-0.5 rounded text-white animate-pulse">LIVE</span>
        </div>
        <div class="space-y-3">
            <div class="flex items-center gap-3 p-2 hover:bg-white/5 rounded cursor-pointer transition" onclick="panToUser(37.7749, -122.4194)">
                <div class="w-2 h-2 rounded-full bg-red-500 animate-ping"></div>
                <div>
                    <p class="text-sm font-medium text-gray-200">Emergency #1234</p>
                    <p class="text-xs text-gray-400">San Francisco, CA</p>
                </div>
            </div>
             <div class="flex items-center gap-3 p-2 hover:bg-white/5 rounded cursor-pointer transition" onclick="panToUser(34.0522, -118.2437)">
                <div class="w-2 h-2 rounded-full bg-yellow-500"></div>
                <div>
                    <p class="text-sm font-medium text-gray-200">Emergency #1230</p>
                    <p class="text-xs text-gray-400">Los Angeles, CA</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize Map
        var map = L.map('map').setView([37.7749, -122.4194], 6);

        // Dark Mode Tiles
        L.tileLayer('https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors &copy; <a href="https://carto.com/attributions">CARTO</a>',
            subdomains: 'abcd',
            maxZoom: 20
        }).addTo(map);

        // Custom Icon
        var redIcon = L.icon({
            iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-red.png',
            shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
            iconSize: [25, 41],
            iconAnchor: [12, 41],
            popupAnchor: [1, -34],
            shadowSize: [41, 41]
        });

        // Add Markers
        var marker1 = L.marker([37.7749, -122.4194], {icon: redIcon}).addTo(map)
            .bindPopup('<strong style="color:red">EMERGENCY #1234</strong><br>Status: Active<br>User: John Doe')
            .openPopup();

        var marker2 = L.marker([34.0522, -118.2437]).addTo(map)
            .bindPopup('<strong>Emergency #1230</strong><br>Status: Responding');

        // Circle for accuracy
        L.circle([37.7749, -122.4194], {
            color: 'red',
            fillColor: '#f03',
            fillOpacity: 0.2,
            radius: 5000 // 5km
        }).addTo(map);

        window.panToUser = function(lat, lng) {
            map.flyTo([lat, lng], 13);
        }
    });
</script>
@endsection
