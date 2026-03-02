@extends('layouts.app')

@section('header', 'Dashboard Overview')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- Card 1 -->
    <div class="bg-gray-800 rounded-lg p-6 shadow-lg border-l-4 border-red-600 flex items-center justify-between">
        <div>
            <p class="text-gray-400 text-sm font-medium uppercase">Active Emergencies</p>
            <p class="text-3xl font-bold text-white mt-1">{{ $activeEmergencies }}</p>
        </div>
        <div class="p-3 bg-red-600/20 rounded-full text-red-500">
            <i class="fa-solid fa-triangle-exclamation text-2xl"></i>
        </div>
    </div>

    <!-- Card 2 -->
    <div class="bg-gray-800 rounded-lg p-6 shadow-lg border-l-4 border-green-500 flex items-center justify-between">
        <div>
            <p class="text-gray-400 text-sm font-medium uppercase">Resolved Cases</p>
            <p class="text-3xl font-bold text-white mt-1">{{ $resolvedCases }}</p>
        </div>
        <div class="p-3 bg-green-500/20 rounded-full text-green-500">
            <i class="fa-solid fa-check-circle text-2xl"></i>
        </div>
    </div>

    <!-- Card 3 -->
    <div class="bg-gray-800 rounded-lg p-6 shadow-lg border-l-4 border-blue-500 flex items-center justify-between">
        <div>
            <p class="text-gray-400 text-sm font-medium uppercase">Users Online</p>
            <p class="text-3xl font-bold text-white mt-1">{{ $usersOnline }}</p>
        </div>
        <div class="p-3 bg-blue-500/20 rounded-full text-blue-500">
            <i class="fa-solid fa-users text-2xl"></i>
        </div>
    </div>

    <!-- Card 4 -->
    <div class="bg-gray-800 rounded-lg p-6 shadow-lg border-l-4 border-yellow-500 flex items-center justify-between">
        <div>
            <p class="text-gray-400 text-sm font-medium uppercase">Incoming Alerts</p>
            <p class="text-3xl font-bold text-white mt-1">{{ $incomingAlerts->count() }}</p>
        </div>
        <div class="p-3 bg-yellow-500/20 rounded-full text-yellow-500 animate-pulse">
            <i class="fa-solid fa-bell text-2xl"></i>
        </div>
    </div>

    <!-- Card 5: Logout -->
    <div class="bg-gray-800 rounded-lg p-6 shadow-lg border-l-4 border-gray-500 flex items-center justify-between hover:bg-gray-700 transition-colors cursor-pointer" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
        <div>
            <p class="text-gray-400 text-sm font-medium uppercase">System</p>
            <p class="text-3xl font-bold text-white mt-1">Logout</p>
        </div>
        <div class="p-3 bg-gray-700 rounded-full text-gray-300">
            <i class="fa-solid fa-right-from-bracket text-2xl"></i>
        </div>
        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
            @csrf
        </form>
    </div>
</div>

<div class="bg-gray-800 rounded-lg shadow-lg overflow-hidden">
    <div class="p-6 border-b border-gray-700 flex justify-between items-center">
        <h3 class="text-lg font-semibold text-white">Recent Emergency Reports</h3>
        <button class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded text-sm transition-colors">
            View All
        </button>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead class="bg-gray-700 text-gray-300 uppercase text-xs">
                <tr>
                    <th class="px-6 py-3">User Name</th>
                    <th class="px-6 py-3">Status</th>
                    <th class="px-6 py-3">Time Reported</th>
                    <th class="px-6 py-3">Location</th>
                    <th class="px-6 py-3">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-700 text-gray-300">
                @forelse($recentReports as $report)
                <tr class="hover:bg-gray-750 transition-colors">
                    <td class="px-6 py-4 font-medium text-white">{{ $report->user->name ?? 'Unknown' }}</td>
                    <td class="px-6 py-4">
                        @if($report->status == 'active')
                            <span class="bg-red-900 text-red-300 text-xs px-2 py-1 rounded-full border border-red-700">Active</span>
                        @elseif($report->status == 'responding')
                            <span class="bg-yellow-900 text-yellow-300 text-xs px-2 py-1 rounded-full border border-yellow-700">Responding</span>
                        @else
                            <span class="bg-green-900 text-green-300 text-xs px-2 py-1 rounded-full border border-green-700">Resolved</span>
                        @endif
                    </td>
                    <td class="px-6 py-4">{{ $report->created_at->diffForHumans() }}</td>
                    <td class="px-6 py-4 text-xs font-mono">
                        {{ number_format($report->latitude, 4) }}, {{ number_format($report->longitude, 4) }}
                    </td>
                    <td class="px-6 py-4">
                        <a href="{{ route('details', $report) }}" class="text-blue-400 hover:text-blue-300 text-sm font-medium">View Details</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-8 text-center text-gray-500">No recent emergencies reported.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
