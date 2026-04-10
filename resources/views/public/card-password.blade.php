<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Protected Card - {{ $card->full_name }}</title>
    <meta name="theme-color" content="#4f46e5">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800" rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gradient-to-br from-indigo-600 via-purple-600 to-pink-500 min-h-screen flex items-center justify-center p-4">
    <div class="max-w-md w-full">
        <div class="bg-white rounded-3xl shadow-2xl p-8">
            <!-- Card Preview -->
            <div class="text-center mb-8">
                <img src="{{ $card->profile_photo_url }}" alt="{{ $card->full_name }}" class="w-24 h-24 rounded-full mx-auto mb-4 border-4 border-indigo-100 shadow-lg object-cover">
                <h1 class="text-2xl font-bold text-gray-900">{{ $card->full_name }}</h1>
                @if($card->designation)
                    <p class="text-gray-600 mt-1">{{ $card->designation }}</p>
                @endif
            </div>

            <!-- Lock Icon -->
            <div class="flex justify-center mb-6">
                <div class="w-16 h-16 bg-gradient-to-br from-indigo-100 to-purple-100 rounded-full flex items-center justify-center">
                    <svg class="w-8 h-8 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                    </svg>
                </div>
            </div>

            <!-- Password Form -->
            <h2 class="text-center text-lg font-semibold text-gray-900 mb-6">This card is password protected</h2>
            
            @if(isset($error))
                <div class="mb-4 p-4 bg-red-50 border border-red-200 rounded-xl text-red-600 text-sm">
                    {{ $error }}
                </div>
            @endif

            <form method="GET" action="{{ route('card.show', $card->slug) }}">
                <div class="mb-4">
                    <input type="password" name="password" required
                        placeholder="Enter password"
                        class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition">
                </div>
                <button type="submit" 
                    class="w-full px-6 py-3 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white font-semibold rounded-xl transition-all shadow-lg hover:shadow-xl">
                    Unlock Card
                </button>
            </form>

            <p class="text-center text-sm text-gray-500 mt-6">
                Ask the card owner for the password
            </p>
        </div>
        
        <p class="text-center text-white/60 text-sm mt-6">
            Powered by DigitalVCard
        </p>
    </div>
</body>
</html>
