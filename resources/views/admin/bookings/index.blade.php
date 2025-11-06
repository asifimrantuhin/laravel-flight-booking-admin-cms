<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bookings Management - TicketOkay</title>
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
                <a href="{{ route('admin.flights.index') }}" class="block px-4 py-2 hover:bg-gray-700">Flights</a>
                <a href="{{ route('admin.bookings.index') }}" class="block px-4 py-2 bg-gray-700">Bookings</a>
                <a href="{{ route('admin.users.index') }}" class="block px-4 py-2 hover:bg-gray-700">Users</a>
            </nav>
            <div class="absolute bottom-0 w-full p-4">
                <a href="{{ route('admin.logout') }}" class="block px-4 py-2 bg-red-600 hover:bg-red-700 rounded text-center">
                    Logout
                </a>
            </div>
        </aside>

        <main class="flex-1 p-8">
            <h1 class="text-3xl font-bold mb-8">Bookings Management</h1>

            @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
            @endif

            <div class="bg-white rounded-lg shadow overflow-hidden">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Booking Ref</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Customer</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Flight</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Route</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Amount</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($bookings as $booking)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $booking->booking_ref }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $booking->first_name }} {{ $booking->last_name }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $booking->airline }} {{ $booking->flight_number }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $booking->origin }} → {{ $booking->destination }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">BDT {{ number_format($booking->total_price, 2) }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 py-1 text-xs rounded-full {{ $booking->status == 'Confirmed' ? 'bg-green-100 text-green-800' : ($booking->status == 'Pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                    {{ $booking->status }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <a href="{{ route('admin.bookings.show', $booking->id) }}" class="text-blue-600 hover:text-blue-800">View</a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="px-6 py-4 text-center text-gray-500">No bookings found</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $bookings->links() }}
            </div>
        </main>
    </div>
</body>
</html>

