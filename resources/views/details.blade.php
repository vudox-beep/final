@extends('layouts.app')

@section('header', 'Emergency Details #' . $emergency->id)

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <!-- User Profile & Status -->
    <div class="bg-gray-800 rounded-lg p-6 shadow-lg">
        <div class="flex items-center gap-4 mb-6">
            <div class="w-16 h-16 rounded-full bg-gray-700 flex items-center justify-center text-2xl text-gray-400">
                <i class="fa-solid fa-user"></i>
            </div>
            <div>
                <h3 class="text-xl font-bold text-white">{{ $emergency->user->name ?? 'Unknown User' }}</h3>
                <p class="text-gray-400 text-sm">Phone: +1 555-0123</p>
                <p class="text-gray-500 text-xs">Reported: {{ $emergency->created_at->format('M d, Y h:i A') }}</p>
            </div>
            <div class="ml-auto">
                 @if($emergency->status == 'active')
                    <span class="bg-red-900 text-red-300 text-sm px-3 py-1 rounded-full border border-red-700 animate-pulse">Active</span>
                @elseif($emergency->status == 'responding')
                    <span class="bg-yellow-900 text-yellow-300 text-sm px-3 py-1 rounded-full border border-yellow-700">Responding</span>
                @else
                    <span class="bg-green-900 text-green-300 text-sm px-3 py-1 rounded-full border border-green-700">Resolved</span>
                @endif
            </div>
        </div>

        <div class="border-t border-gray-700 pt-4">
            <label class="block text-gray-400 text-sm font-medium mb-2">Emergency Status</label>
            <div class="flex gap-2">
                <button onclick="updateStatus('active')" class="flex-1 bg-red-600/20 hover:bg-red-600/40 text-red-500 py-2 rounded border border-red-600/50 transition {{ $emergency->status == 'active' ? 'bg-red-600 text-white' : '' }}">Active</button>
                <button onclick="updateStatus('responding')" class="flex-1 bg-yellow-600/20 hover:bg-yellow-600/40 text-yellow-500 py-2 rounded border border-yellow-600/50 transition {{ $emergency->status == 'responding' ? 'bg-yellow-600 text-white' : '' }}">Responding</button>
                <button onclick="updateStatus('resolved')" class="flex-1 bg-green-600/20 hover:bg-green-600/40 text-green-500 py-2 rounded border border-green-600/50 transition {{ $emergency->status == 'resolved' ? 'bg-green-600 text-white' : '' }}">Resolved</button>
            </div>
        </div>
    </div>

    <!-- Live Audio -->
    <div class="bg-gray-800 rounded-lg p-6 shadow-lg flex flex-col justify-center items-center text-center">
        <div class="w-20 h-20 bg-gray-700 rounded-full flex items-center justify-center mb-4 relative">
             <i class="fa-solid fa-microphone text-3xl text-gray-400"></i>
             @if($emergency->is_live)
             <span class="absolute top-0 right-0 w-4 h-4 bg-red-500 rounded-full animate-ping"></span>
             @endif
        </div>
        <h4 class="text-lg font-bold text-white mb-1">Audio Monitoring</h4>
        <p class="text-sm text-gray-400 mb-6">{{ $emergency->is_live ? 'Live Audio Stream Active' : 'Recording Available' }}</p>
        
        <div class="w-full bg-gray-900 rounded-full h-2 mb-4 overflow-hidden">
            <div class="bg-red-500 h-full w-2/3 animate-pulse"></div>
        </div>
        
        <div class="flex gap-4">
            <button class="bg-gray-700 hover:bg-gray-600 text-white px-4 py-2 rounded-full"><i class="fa-solid fa-backward"></i></button>
            <button class="bg-red-600 hover:bg-red-700 text-white w-12 h-12 rounded-full flex items-center justify-center shadow-lg transform hover:scale-105 transition"><i class="fa-solid fa-play"></i></button>
            <button class="bg-gray-700 hover:bg-gray-600 text-white px-4 py-2 rounded-full"><i class="fa-solid fa-forward"></i></button>
        </div>
    </div>

    <!-- Location Map Preview -->
    <div class="bg-gray-800 rounded-lg p-6 shadow-lg md:col-span-2 h-80 relative overflow-hidden group">
         <iframe 
            width="100%" 
            height="100%" 
            frameborder="0" 
            style="border:0"
            src="https://maps.google.com/maps?q={{ $emergency->latitude }},{{ $emergency->longitude }}&z=15&output=embed"
            class="opacity-75 group-hover:opacity-100 transition duration-500 grayscale group-hover:grayscale-0 invert"
        ></iframe>
        <div class="absolute top-4 left-4 bg-gray-900/80 p-2 rounded text-xs font-mono text-white backdrop-blur">
            Lat: {{ number_format($emergency->latitude, 6) }} | Lng: {{ number_format($emergency->longitude, 6) }}
        </div>
    </div>

    <!-- Notes Section -->
    <div class="bg-gray-800 rounded-lg p-6 shadow-lg md:col-span-2">
        <h4 class="text-lg font-bold text-white mb-4">Responder Notes</h4>
        <textarea class="w-full bg-gray-900 text-gray-300 rounded border border-gray-700 p-4 focus:outline-none focus:border-red-500 h-32" placeholder="Add notes about the incident..."></textarea>
        <div class="mt-4 flex justify-end">
            <button class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded transition">Save Notes</button>
        </div>
    </div>
</div>

<script>
    function updateStatus(status) {
        // In a real app, send AJAX request here
        // fetch(`/api/emergency/{{ $emergency->id }}/status`, { method: 'POST', body: JSON.stringify({status}) })
        alert('Status updated to: ' + status);
        location.reload(); // Quick hack for demo
    }
</script>
@endsection
