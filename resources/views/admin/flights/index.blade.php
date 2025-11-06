<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Flights Management - TicketOkay</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">
    <div class="flex">
        <aside class="w-64 bg-gray-800 text-white h-screen sticky top-0">
            <div class="p-4">
                <h2 class="text-2xl font-bold">TicketOkay</h2>
                <p class="text-gray-400">Admin Panel</p>
                @if(session('admin_name'))
                <p class="text-sm text-gray-300 mt-2">Welcome, {{ session('admin_name') }}</p>
                @endif
            </div>
            <nav class="mt-4">
                <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 hover:bg-gray-700">Dashboard</a>
                <a href="{{ route('admin.flights.index') }}" class="block px-4 py-2 bg-gray-700">Flights</a>
                <a href="{{ route('admin.bookings.index') }}" class="block px-4 py-2 hover:bg-gray-700">Bookings</a>
                <a href="{{ route('admin.users.index') }}" class="block px-4 py-2 hover:bg-gray-700">Users</a>
            </nav>
            <div class="absolute bottom-0 w-full p-4">
                <a href="{{ route('admin.logout') }}" class="block px-4 py-2 bg-red-600 hover:bg-red-700 rounded text-center">
                    Logout
                </a>
            </div>
        </aside>

        <main class="flex-1 p-8">
            <div class="flex justify-between items-center mb-8">
                <h1 class="text-3xl font-bold">Flights Management</h1>
                <a href="{{ route('admin.flights.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Add New Flight</a>
            </div>

            @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
            @endif

            <div class="bg-white rounded-lg shadow overflow-hidden">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Airline</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Flight No.</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Route</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Departure</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Price</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Seats</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($flights as $flight)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $flight->airline }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $flight->flight_number }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $flight->origin }} → {{ $flight->destination }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">{{ \Carbon\Carbon::parse($flight->departure_time)->format('M d, Y H:i') }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">BDT {{ number_format($flight->price, 2) }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $flight->available_seats }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <a href="{{ route('admin.flights.edit', $flight->id) }}" class="text-blue-600 hover:text-blue-800">Edit</a>
                                <form action="{{ route('admin.flights.destroy', $flight->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800 ml-2" onclick="return confirm('Are you sure?')">Delete</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="px-6 py-4 text-center text-gray-500">No flights found</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $flights->links() }}
            </div>
        </main>
    </div>
</body>
</html>

