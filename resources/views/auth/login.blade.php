<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Emergency Response</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-900 flex items-center justify-center h-screen">

    <div class="bg-gray-800 p-8 rounded-lg shadow-lg w-full max-w-md border border-gray-700">
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-red-600 mb-2">
                <i class="fa-solid fa-shield-halved"></i> RESCUE OPS
            </h1>
            <p class="text-gray-400">Restricted Access - Admin Only</p>
        </div>

        <form action="{{ route('login.post') }}" method="POST">
            @csrf
            
            <div class="mb-6">
                <label for="email" class="block text-gray-300 text-sm font-bold mb-2">Email Address</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-500">
                        <i class="fa-solid fa-envelope"></i>
                    </span>
                    <input type="email" name="email" id="email" 
                        class="w-full bg-gray-900 text-white border border-gray-700 rounded py-3 pl-10 pr-3 focus:outline-none focus:border-red-500 @error('email') border-red-500 @enderror"
                        placeholder="admin@example.com" value="{{ old('email') }}" required autofocus>
                </div>
                @error('email')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-8">
                <label for="password" class="block text-gray-300 text-sm font-bold mb-2">Password</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-500">
                        <i class="fa-solid fa-lock"></i>
                    </span>
                    <input type="password" name="password" id="password" 
                        class="w-full bg-gray-900 text-white border border-gray-700 rounded py-3 pl-10 pr-3 focus:outline-none focus:border-red-500"
                        placeholder="••••••••" required>
                </div>
            </div>

            <button type="submit" 
                class="w-full bg-red-600 hover:bg-red-700 text-white font-bold py-3 px-4 rounded focus:outline-none focus:shadow-outline transition duration-200 flex items-center justify-center gap-2">
                <i class="fa-solid fa-right-to-bracket"></i> Sign In
            </button>
        </form>

        <div class="mt-6 text-center">
            <p class="text-gray-500 text-xs">
                &copy; {{ date('Y') }} Emergency Response System. All rights reserved.
            </p>
        </div>
    </div>

</body>
</html>
