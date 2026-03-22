<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Admin Dashboard' }}</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
    {{ $header ?? '' }}
</head>
<body class="bg-gray-100 text-gray-800 flex min-h-screen">
    <!-- Sidebar -->
    <aside class="w-64 bg-slate-900 text-white flex flex-col transition-all duration-300">
        <div class="p-6 flex items-center justify-center border-b border-slate-700">
            <h1 class="text-2xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-indigo-500">
                <i class="fas fa-chart-pie mr-2 text-blue-500"></i>Admin Pro
            </h1>
        </div>
        <nav class="flex-1 px-4 py-6 space-y-2">
            <a href="{{ url('/admin') }}" class="flex items-center px-4 py-3 bg-blue-600 text-white rounded-lg shadow-md transition-all hover:bg-blue-700">
                <i class="fas fa-home w-6"></i>
                <span class="font-medium">Bảng điều khiển</span>
            </a>
            <a href="#" class="flex items-center px-4 py-3 text-slate-300 hover:bg-slate-800 hover:text-white rounded-lg transition-all">
                <i class="fas fa-box shadow-sm w-6"></i>
                <span class="font-medium">Sản phẩm</span>
            </a>
            <a href="#" class="flex items-center px-4 py-3 text-slate-300 hover:bg-slate-800 hover:text-white rounded-lg transition-all">
                <i class="fas fa-users w-6"></i>
                <span class="font-medium">Khách hàng</span>
            </a>
            <a href="#" class="flex items-center px-4 py-3 text-slate-300 hover:bg-slate-800 hover:text-white rounded-lg transition-all">
                <i class="fas fa-shopping-cart w-6"></i>
                <span class="font-medium">Đơn hàng</span>
            </a>
            <a href="#" class="flex items-center px-4 py-3 text-slate-300 hover:bg-slate-800 hover:text-white rounded-lg transition-all">
                <i class="fas fa-cog w-6"></i>
                <span class="font-medium">Cài đặt</span>
            </a>
        </nav>
        <div class="p-4 border-t border-slate-700">
            <a href="{{ url('/') }}" class="flex items-center px-4 py-2 text-slate-400 hover:text-white transition-all">
                <i class="fas fa-sign-out-alt w-6"></i>
                <span>Trở về Web</span>
            </a>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col overflow-hidden">
        <!-- Topbar -->
        <header class="bg-white shadow-sm border-b border-gray-200 h-16 flex items-center justify-between px-6 z-10">
            <div class="flex items-center">
                <button class="text-gray-500 hover:text-gray-700 focus:outline-none">
                    <i class="fas fa-bars text-xl"></i>
                </button>
            </div>
            <div class="flex items-center space-x-4">
                <button class="text-gray-500 hover:text-blue-600 transition">
                    <i class="fas fa-bell"></i>
                </button>
                <div class="h-8 w-8 rounded-full bg-gradient-to-r from-blue-500 to-indigo-600 flex items-center justify-center text-white font-bold shadow">
                    AD
                </div>
            </div>
        </header>

        <!-- Page Content -->
        <main class="flex-1 overflow-y-auto bg-slate-50 p-6">
            {{ $slot }}
        </main>
    </div>
    {{ $footer ?? '' }}
</body>
</html>