<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Flight - TicketOkay</title>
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
            <div class="bg-white rounded-lg shadow-lg p-8">
                <div class="flex justify-between items-center mb-6">
                    <h1 class="text-3xl font-bold">Edit Flight</h1>
                    <a href="{{ route('admin.flights.index') }}" class="text-gray-600 hover:text-gray-800">
                        ← Back to Flights
                    </a>
                </div>

                @if($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <form action="{{ route('admin.flights.update', $flight->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-gray-700 font-semibold mb-2">Airline</label>
                            <input type="text" name="airline" value="{{ old('airline', $flight->airline) }}" 
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" required>
                        </div>
                        <div>
                            <label class="block text-gray-700 font-semibold mb-2">Flight Number</label>
                            <input type="text" name="flight_number" value="{{ old('flight_number', $flight->flight_number) }}" 
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" required>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-gray-700 font-semibold mb-2">Origin</label>
                            <select name="origin" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" required>
                                <option value="">Select Origin</option>
                                @foreach($cities as $city)
                                <option value="{{ $city->code }}" {{ ($flight->origin == $city->code || old('origin') == $city->code) ? 'selected' : '' }}>
                                    {{ $city->name }} ({{ $city->code }})
                                </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-gray-700 font-semibold mb-2">Destination</label>
                            <select name="destination" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" required>
                                <option value="">Select Destination</option>
                                @foreach($cities as $city)
                                <option value="{{ $city->code }}" {{ ($flight->destination == $city->code || old('destination') == $city->code) ? 'selected' : '' }}>
                                    {{ $city->name }} ({{ $city->code }})
                                </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-gray-700 font-semibold mb-2">Departure Time</label>
                            <input type="datetime-local" name="departure_time" value="{{ old('departure_time', date('Y-m-d\TH:i', strtotime($flight->departure_time))) }}" 
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" required>
                        </div>
                        <div>
                            <label class="block text-gray-700 font-semibold mb-2">Arrival Time</label>
                            <input type="datetime-local" name="arrival_time" value="{{ old('arrival_time', date('Y-m-d\TH:i', strtotime($flight->arrival_time))) }}" 
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" required>
                        </div>
                    </div>

                    <div class="grid grid-cols-3 gap-4 mb-4">
                        <div>
                            <label class="block text-gray-700 font-semibold mb-2">Duration</label>
                            <input type="text" name="duration" value="{{ old('duration', $flight->duration) }}" placeholder="e.g., 2h 30m"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" required>
                        </div>
                        <div>
                            <label class="block text-gray-700 font-semibold mb-2">Class</label>
                            <select name="class" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" required>
                                <option value="Economy" {{ ($flight->class == 'Economy' || old('class') == 'Economy') ? 'selected' : '' }}>Economy</option>
                                <option value="Premium Economy" {{ ($flight->class == 'Premium Economy' || old('class') == 'Premium Economy') ? 'selected' : '' }}>Premium Economy</option>
                                <option value="Business" {{ ($flight->class == 'Business' || old('class') == 'Business') ? 'selected' : '' }}>Business</option>
                                <option value="First" {{ ($flight->class == 'First' || old('class') == 'First') ? 'selected' : '' }}>First</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-gray-700 font-semibold mb-2">Price</label>
                            <input type="number" name="price" value="{{ old('price', $flight->price) }}" step="0.01" min="0"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" required>
                        </div>
                    </div>

                    <div class="mb-6">
                        <label class="block text-gray-700 font-semibold mb-2">Available Seats</label>
                        <input type="number" name="available_seats" value="{{ old('available_seats', $flight->available_seats) }}" min="0"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" required>
                    </div>

                    <div class="flex gap-4">
                        <button type="submit" class="bg-blue-600 text-white px-8 py-3 rounded-lg hover:bg-blue-700 font-semibold">
                            Update Flight
                        </button>
                        <a href="{{ route('admin.flights.index') }}" class="bg-gray-300 text-gray-800 px-8 py-3 rounded-lg hover:bg-gray-400 font-semibold">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </main>
    </div>
</body>
</html>

