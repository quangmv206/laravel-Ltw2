<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Store Front' }}</title>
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
<body class="bg-gray-50 text-gray-800 flex flex-col min-h-screen">
    <!-- Navbar -->
    <header class="bg-white shadow">
        <div class="container mx-auto px-4 py-4 flex justify-between items-center">
            <a href="{{ url('/') }}" class="text-2xl font-bold text-indigo-600 flex items-center">
                <i class="fas fa-shopping-cart mr-2"></i> TechStore
            </a>
            <nav class="hidden md:flex space-x-8">
                <a href="{{ url('/') }}" class="text-gray-600 hover:text-indigo-600 font-medium transition duration-300">Trang chủ</a>
                <a href="{{ url('/san-pham') }}" class="text-gray-600 hover:text-indigo-600 font-medium transition duration-300">Sản phẩm</a>
                <a href="{{ url('/lien-he') }}" class="text-gray-600 hover:text-indigo-600 font-medium transition duration-300">Liên hệ</a>
            </nav>
            <div class="flex items-center space-x-4">
                <a href="#" class="text-gray-600 hover:text-indigo-600"><i class="fas fa-search"></i></a>
                <a href="#" class="text-gray-600 hover:text-indigo-600"><i class="fas fa-shopping-bag"></i></a>
                <a href="{{ url('/admin') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition duration-300">Đăng nhập</a>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-grow">
        {{ $slot }}
    </main>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white mt-12">
        <div class="container mx-auto px-4 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <h3 class="text-xl font-bold mb-4 flex items-center">
                        <i class="fas fa-shopping-cart mr-2 text-indigo-400"></i> TechStore
                    </h3>
                    <p class="text-gray-400 text-sm">Cửa hàng cung cấp các thiết bị công nghệ hàng đầu thế giới với giá cả phải chăng và dịch vụ tận tâm.</p>
                </div>
                <div>
                    <h4 class="text-lg font-semibold mb-4 text-gray-200">Liên kết</h4>
                    <ul class="space-y-2 text-gray-400 text-sm">
                        <li><a href="{{ url('/') }}" class="hover:text-indigo-400 transition">Trang chủ</a></li>
                        <li><a href="{{ url('/san-pham') }}" class="hover:text-indigo-400 transition">Sản phẩm</a></li>
                        <li><a href="{{ url('/lien-he') }}" class="hover:text-indigo-400 transition">Liên hệ</a></li>
                        <li><a href="#" class="hover:text-indigo-400 transition">Về chúng tôi</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-lg font-semibold mb-4 text-gray-200">Hỗ trợ</h4>
                    <ul class="space-y-2 text-gray-400 text-sm">
                        <li><a href="#" class="hover:text-indigo-400 transition">Chính sách bảo hành</a></li>
                        <li><a href="#" class="hover:text-indigo-400 transition">Chính sách đổi trả</a></li>
                        <li><a href="#" class="hover:text-indigo-400 transition">Hướng dẫn mua hàng</a></li>
                        <li><a href="#" class="hover:text-indigo-400 transition">Câu hỏi thường gặp</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-lg font-semibold mb-4 text-gray-200">Đăng ký nhận tin</h4>
                    <p class="text-gray-400 text-sm mb-4">Nhận thông báo về các sản phẩm mới và chương trình khuyến mãi.</p>
                    <div class="flex">
                        <input type="email" placeholder="Email của bạn" class="px-4 py-2 w-full rounded-l-lg text-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        <button class="bg-indigo-600 px-4 py-2 rounded-r-lg hover:bg-indigo-700 transition">Gửi</button>
                    </div>
                </div>
            </div>
            <div class="border-t border-gray-800 mt-12 pt-8 text-center text-gray-500 text-sm">
                &copy; {{ date('Y') }} TechStore. Tất cả các quyền được bảo lưu. Thiết kế bởi Sinh Viên.
            </div>
        </div>
    </footer>
    {{ $footer ?? '' }}
</body>
</html>