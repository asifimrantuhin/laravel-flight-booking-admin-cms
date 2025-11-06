<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Details - TicketOkay</title>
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
            <div class="bg-white rounded-lg shadow-lg p-8">
                <div class="flex justify-between items-center mb-6">
                    <h1 class="text-3xl font-bold">Booking Details</h1>
                    <a href="{{ route('admin.bookings.index') }}" class="text-gray-600 hover:text-gray-800">
                        ← Back to Bookings
                    </a>
                </div>

                @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    {{ session('success') }}
                </div>
                @endif

                <div class="grid grid-cols-2 gap-6 mb-6">
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h3 class="font-bold text-gray-800 mb-3">Customer Information</h3>
                        <p class="mb-2"><span class="font-semibold">Name:</span> {{ $booking->first_name }} {{ $booking->last_name }}</p>
                        <p class="mb-2"><span class="font-semibold">Email:</span> {{ $booking->email }}</p>
                        <p><span class="font-semibold">Phone:</span> {{ $booking->phone }}</p>
                    </div>

                    <div class="bg-purple-50 p-6 rounded-lg">
                        <h3 class="font-bold text-gray-800 mb-3">Booking Information</h3>
                        <p class="mb-2"><span class="font-semibold">Booking Ref:</span> {{ $booking->booking_ref }}</p>
                        <p class="mb-2"><span class="font-semibold">Status:</span> 
                            <span class="px-2 py-1 text-xs rounded-full {{ $booking->status == 'Confirmed' ? 'bg-green-100 text-green-800' : ($booking->status == 'Pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                {{ $booking->status }}
                            </span>
                        </p>
                        <p><span class="font-semibold">Date:</span> {{ \Carbon\Carbon::parse($booking->created_at)->format('M d, Y H:i') }}</p>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-6 mb-6">
                    <div class="bg-green-50 p-6 rounded-lg">
                        <h3 class="font-bold text-gray-800 mb-3">Flight Information</h3>
                        <p class="mb-2"><span class="font-semibold">Airline:</span> {{ $booking->airline }}</p>
                        <p class="mb-2"><span class="font-semibold">Flight:</span> {{ $booking->flight_number }}</p>
                        <p class="mb-2"><span class="font-semibold">Route:</span> {{ $booking->origin }} → {{ $booking->destination }}</p>
                        <p><span class="font-semibold">Departure:</span> {{ \Carbon\Carbon::parse($booking->departure_time)->format('M d, Y H:i') }}</p>
                    </div>

                    <div class="bg-yellow-50 p-6 rounded-lg">
                        <h3 class="font-bold text-gray-800 mb-3">Passenger Details</h3>
                        <div class="text-sm">
                            {!! nl2br(e($booking->passengers)) !!}
                        </div>
                    </div>
                </div>

                <div class="bg-gray-50 p-6 rounded-lg mb-6">
                    <h3 class="font-bold text-gray-800 mb-3">Payment Information</h3>
                    <p class="text-2xl font-bold text-blue-600">Total: BDT {{ number_format($booking->total_price, 2) }}</p>
                </div>

                <form action="{{ route('admin.bookings.updateStatus', $booking->id) }}" method="POST" class="flex gap-4">
                    @csrf
                    @method('PUT')
                    <div class="flex-1">
                        <label class="block text-gray-700 font-semibold mb-2">Update Status</label>
                        <select name="status" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                            <option value="Pending" {{ $booking->status == 'Pending' ? 'selected' : '' }}>Pending</option>
                            <option value="Confirmed" {{ $booking->status == 'Confirmed' ? 'selected' : '' }}>Confirmed</option>
                            <option value="Cancelled" {{ $booking->status == 'Cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                    </div>
                    <div class="flex items-end">
                        <button type="submit" class="bg-blue-600 text-white px-8 py-2 rounded-lg hover:bg-blue-700 font-semibold">
                            Update Status
                        </button>
                    </div>
                </form>
            </div>
        </main>
    </div>
</body>
</html>

