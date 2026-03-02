<?php

namespace App\Http\Controllers;

use App\Models\Emergency;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EmergencyController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
        ]);

        $emergency = Emergency::create([
            'user_id' => $request->user()->id ?? 1, // Fallback to user 1 for demo if not auth
            'status' => 'active',
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'accuracy' => $request->accuracy,
            'is_live' => true,
        ]);

        // Broadcast event here (TODO)

        return response()->json($emergency, 201);
    }

    public function updateLocation(Request $request, Emergency $emergency)
    {
        $emergency->update([
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'accuracy' => $request->accuracy,
        ]);

        // Broadcast location update (TODO)

        return response()->json($emergency);
    }

    public function uploadAudio(Request $request, Emergency $emergency)
    {
        if ($request->hasFile('audio')) {
            $path = $request->file('audio')->store('emergency-audio', 'public');
            $emergency->update(['audio_path' => $path]);
        }

        return response()->json(['path' => $path]);
    }

    public function resolve(Emergency $emergency)
    {
        $emergency->update([
            'status' => 'resolved',
            'is_live' => false
        ]);

        return response()->json($emergency);
    }
}
