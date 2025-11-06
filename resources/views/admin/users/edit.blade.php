<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User - TicketOkay</title>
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
                <a href="{{ route('admin.bookings.index') }}" class="block px-4 py-2 hover:bg-gray-700">Bookings</a>
                <a href="{{ route('admin.users.index') }}" class="block px-4 py-2 bg-gray-700">Users</a>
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
                    <h1 class="text-3xl font-bold">Edit User</h1>
                    <a href="{{ route('admin.users.index') }}" class="text-gray-600 hover:text-gray-800">
                        ← Back to Users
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

                <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-gray-700 font-semibold mb-2">First Name</label>
                            <input type="text" name="first_name" value="{{ old('first_name', $user->first_name) }}" 
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" required>
                        </div>
                        <div>
                            <label class="block text-gray-700 font-semibold mb-2">Last Name</label>
                            <input type="text" name="last_name" value="{{ old('last_name', $user->last_name) }}" 
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 font-semibold mb-2">Email</label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}" 
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" required>
                    </div>

                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-gray-700 font-semibold mb-2">New Password (leave blank to keep current)</label>
                            <input type="password" name="password" value="{{ old('password') }}" 
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="block text-gray-700 font-semibold mb-2">Phone</label>
                            <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" 
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                        </div>
                    </div>

                    <div class="mb-6">
                        <label class="block text-gray-700 font-semibold mb-2">User Type</label>
                            <select name="user_type" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" required>
                                <option value="B2C" {{ ($user->user_type == 'B2C' || old('user_type') == 'B2C') ? 'selected' : '' }}>B2C (Individual)</option>
                                <option value="B2B" {{ ($user->user_type == 'B2B' || old('user_type') == 'B2B') ? 'selected' : '' }}>B2B (Business)</option>
                                <option value="Admin" {{ ($user->user_type == 'Admin' || old('user_type') == 'Admin') ? 'selected' : '' }}>Admin</option>
                            </select>
                    </div>

                    <div class="flex gap-4">
                        <button type="submit" class="bg-blue-600 text-white px-8 py-3 rounded-lg hover:bg-blue-700 font-semibold">
                            Update User
                        </button>
                        <a href="{{ route('admin.users.index') }}" class="bg-gray-300 text-gray-800 px-8 py-3 rounded-lg hover:bg-gray-400 font-semibold">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </main>
    </div>
</body>
</html>

