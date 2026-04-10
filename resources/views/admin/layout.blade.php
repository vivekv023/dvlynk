<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - DigitalVCard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body class="bg-gray-100">
    <div class="flex min-h-screen">
        <!-- Mobile Menu Button -->
        <button id="menuBtn" class="fixed top-4 left-4 z-50 p-2 bg-gray-900 text-white rounded-lg lg:hidden">
            <i class="fas fa-bars w-6 h-6"></i>
        </button>

        <!-- Overlay -->
        <div id="sidebarOverlay" class="fixed inset-0 bg-black bg-opacity-50 z-40 hidden lg:hidden" onclick="closeSidebar()"></div>

        <!-- Sidebar -->
        <aside id="sidebar" class="fixed lg:static inset-y-0 left-0 z-50 w-64 bg-gray-900 text-white transform -translate-x-full lg:translate-x-0 transition-transform duration-300">
            <div class="p-6 flex items-center justify-between">
                <h1 class="text-xl font-bold">Admin Panel</h1>
                <button id="closeBtn" class="lg:hidden p-2 text-white hover:text-gray-300">
                    <i class="fas fa-times w-5 h-5"></i>
                </button>
            </div>
            <nav class="mt-6">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-6 py-3 hover:bg-gray-800 {{ request()->routeIs('admin.dashboard') ? 'bg-gray-800 border-l-4 border-indigo-500' : '' }}">
                    <i class="fas fa-home w-5"></i> Dashboard
                </a>
                <a href="{{ route('admin.users') }}" class="flex items-center gap-3 px-6 py-3 hover:bg-gray-800 {{ request()->routeIs('admin.users*') ? 'bg-gray-800 border-l-4 border-indigo-500' : '' }}">
                    <i class="fas fa-users w-5"></i> Users
                </a>
                <a href="{{ route('admin.cards') }}" class="flex items-center gap-3 px-6 py-3 hover:bg-gray-800 {{ request()->routeIs('admin.cards*') ? 'bg-gray-800 border-l-4 border-indigo-500' : '' }}">
                    <i class="fas fa-id-card w-5"></i> Cards
                </a>
                <a href="{{ route('admin.subscriptions') }}" class="flex items-center gap-3 px-6 py-3 hover:bg-gray-800 {{ request()->routeIs('admin.subscriptions*') ? 'bg-gray-800 border-l-4 border-indigo-500' : '' }}">
                    <i class="fas fa-credit-card w-5"></i> Subscriptions
                </a>
                <a href="{{ route('admin.plans') }}" class="flex items-center gap-3 px-6 py-3 hover:bg-gray-800 {{ request()->routeIs('admin.plans*') ? 'bg-gray-800 border-l-4 border-indigo-500' : '' }}">
                    <i class="fas fa-tags w-5"></i> Plans
                </a>
                <a href="{{ route('admin.features.index') }}" class="flex items-center gap-3 px-6 py-3 hover:bg-gray-800 {{ request()->routeIs('admin.features*') ? 'bg-gray-800 border-l-4 border-indigo-500' : '' }}">
                    <i class="fas fa-cubes w-5"></i> Features
                </a>
                <a href="{{ route('admin.referrals.index') }}" class="flex items-center gap-3 px-6 py-3 hover:bg-gray-800 {{ request()->routeIs('admin.referrals*') ? 'bg-gray-800 border-l-4 border-indigo-500' : '' }}">
                    <i class="fas fa-users-rectangle w-5"></i> Referrals
                </a>
                <a href="{{ route('admin.testimonials.index') }}" class="flex items-center gap-3 px-6 py-3 hover:bg-gray-800 {{ request()->routeIs('admin.testimonials*') ? 'bg-gray-800 border-l-4 border-indigo-500' : '' }}">
                    <i class="fas fa-comments w-5"></i> Testimonials
                </a>
                <a href="{{ route('admin.ads.index') }}" class="flex items-center gap-3 px-6 py-3 hover:bg-gray-800 {{ request()->routeIs('admin.ads*') ? 'bg-gray-800 border-l-4 border-indigo-500' : '' }}">
                    <i class="fas fa-ad w-5"></i> Ads
                </a>
                <a href="{{ route('admin.leads') }}" class="flex items-center gap-3 px-6 py-3 hover:bg-gray-800 {{ request()->routeIs('admin.leads*') ? 'bg-gray-800 border-l-4 border-indigo-500' : '' }}">
                    <i class="fas fa-leads w-5"></i> Leads
                </a>
                <a href="{{ route('admin.settings') }}" class="flex items-center gap-3 px-6 py-3 hover:bg-gray-800 {{ request()->routeIs('admin.settings*') ? 'bg-gray-800 border-l-4 border-indigo-500' : '' }}">
                    <i class="fas fa-cog w-5"></i> Settings
                </a>
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-6 py-3 hover:bg-gray-800 mt-6 border-t border-gray-700">
                    <i class="fas fa-arrow-left w-5"></i> Back to App
                </a>
            </nav>
        </aside>

        <main class="flex-1 p-4 sm:p-6 lg:p-8 lg:ml-0">
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    {{ session('error') }}
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <script>
        const menuBtn = document.getElementById('menuBtn');
        const closeBtn = document.getElementById('closeBtn');
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebarOverlay');

        function openSidebar() {
            sidebar.classList.remove('-translate-x-full');
            overlay.classList.remove('hidden');
        }

        function closeSidebar() {
            sidebar.classList.add('-translate-x-full');
            overlay.classList.add('hidden');
        }

        menuBtn.addEventListener('click', openSidebar);
        closeBtn.addEventListener('click', closeSidebar);
    </script>
</body>
</html>
