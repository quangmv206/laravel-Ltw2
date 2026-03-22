<x-layout-frontend>
    <x-slot:title>Trang Chủ - TechStore</x-slot:title>

    <!-- Hero Section -->
    <section class="relative bg-gradient-to-r from-indigo-700 to-purple-800 text-white overflow-hidden">
        <div class="container mx-auto px-4 py-24 relative z-10 flex flex-col md:flex-row items-center">
            <div class="md:w-1/2 mb-10 md:mb-0">
                <h1 class="text-5xl md:text-6xl font-extrabold leading-tight mb-6">
                    Công nghệ Đỉnh cao <br/>
                    <span class="text-indigo-300">Trong tầm tay bạn</span>
                </h1>
                <p class="text-xl text-indigo-100 mb-8 max-w-lg">
                    Khám phá bộ sưu tập thiết bị thông minh, điện thoại, máy tính và phụ kiện hiện đại nhất với mức giá không thể tin nổi.
                </p>
                <div class="flex space-x-4">
                    <a href="{{ url('san-pham') }}" class="px-8 py-3 bg-white text-indigo-700 font-bold rounded-lg hover:bg-indigo-50 transition shadow-lg">Mua ngay</a>
                    <a href="#" class="px-8 py-3 border border-white text-white font-bold rounded-lg hover:bg-white hover:text-indigo-700 transition">Tìm hiểu thêm</a>
                </div>
            </div>
            <div class="md:w-1/2 flex justify-center">
                <!-- Example image using asset as required by instructions -->
                <img src="https://images.unsplash.com/photo-1498049794561-7780e7231661?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80" alt="Tech Setup" class="rounded-2xl shadow-2xl transform hover:scale-105 transition duration-500">
            </div>
        </div>
        <!-- Decorative blobs -->
        <div class="absolute top-0 right-0 -mr-20 -mt-20 w-64 h-64 rounded-full bg-white opacity-10"></div>
        <div class="absolute bottom-0 left-0 -ml-20 -mb-20 w-80 h-80 rounded-full bg-indigo-500 opacity-20"></div>
    </section>

    <!-- Categories section -->
    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold text-center mb-12 text-gray-800">Danh Mục Nổi Bật</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                <!-- Cat 1 -->
                <div class="bg-white rounded-xl shadow-sm p-6 text-center hover:shadow-xl hover:-translate-y-2 transition duration-300 cursor-pointer border border-gray-100">
                    <div class="w-16 h-16 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center mx-auto mb-4 text-2xl">
                        <i class="fas fa-laptop"></i>
                    </div>
                    <h3 class="font-semibold text-lg text-gray-800">Laptop</h3>
                </div>
                <!-- Cat 2 -->
                <div class="bg-white rounded-xl shadow-sm p-6 text-center hover:shadow-xl hover:-translate-y-2 transition duration-300 cursor-pointer border border-gray-100">
                    <div class="w-16 h-16 bg-purple-100 text-purple-600 rounded-full flex items-center justify-center mx-auto mb-4 text-2xl">
                        <i class="fas fa-mobile-alt"></i>
                    </div>
                    <h3 class="font-semibold text-lg text-gray-800">Điện thoại</h3>
                </div>
                <!-- Cat 3 -->
                <div class="bg-white rounded-xl shadow-sm p-6 text-center hover:shadow-xl hover:-translate-y-2 transition duration-300 cursor-pointer border border-gray-100">
                    <div class="w-16 h-16 bg-green-100 text-green-600 rounded-full flex items-center justify-center mx-auto mb-4 text-2xl">
                        <i class="fas fa-headphones"></i>
                    </div>
                    <h3 class="font-semibold text-lg text-gray-800">Phụ kiện</h3>
                </div>
                <!-- Cat 4 -->
                <div class="bg-white rounded-xl shadow-sm p-6 text-center hover:shadow-xl hover:-translate-y-2 transition duration-300 cursor-pointer border border-gray-100">
                    <div class="w-16 h-16 bg-orange-100 text-orange-600 rounded-full flex items-center justify-center mx-auto mb-4 text-2xl">
                        <i class="fas fa-camera"></i>
                    </div>
                    <h3 class="font-semibold text-lg text-gray-800">Camera</h3>
                </div>
            </div>
        </div>
    </section>

    <!-- Products section -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center mb-10">
                <h2 class="text-3xl font-bold text-gray-800">Sản phẩm mới nhất</h2>
                <a href="{{ url('san-pham') }}" class="text-indigo-600 font-medium hover:text-indigo-800">Xem tất cả <i class="fas fa-arrow-right ml-1"></i></a>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                @for ($i = 1; $i <= 4; $i++)
                <div class="bg-white rounded-xl border border-gray-100 overflow-hidden shadow-sm hover:shadow-xl transition duration-300 group">
                    <div class="relative overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1546868871-7041f2a55e12?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60" alt="Product" class="w-full h-64 object-cover transform group-hover:scale-110 transition duration-500">
                        <div class="absolute inset-0 bg-black bg-opacity-40 opacity-0 group-hover:opacity-100 transition duration-300 flex items-center justify-center space-x-4">
                            <button class="w-10 h-10 bg-white text-gray-900 rounded-full flex items-center justify-center hover:bg-indigo-600 hover:text-white transition"><i class="fas fa-heart"></i></button>
                            <a href="{{ url('san-pham/demo-'.$i) }}" class="w-10 h-10 bg-white text-gray-900 rounded-full flex items-center justify-center hover:bg-indigo-600 hover:text-white transition"><i class="fas fa-eye"></i></a>
                            <button class="w-10 h-10 bg-indigo-600 text-white rounded-full flex items-center justify-center hover:bg-indigo-700 transition"><i class="fas fa-shopping-cart"></i></button>
                        </div>
                        <div class="absolute top-4 left-4 bg-red-500 text-white text-xs font-bold px-3 py-1 rounded-full">MỚI</div>
                    </div>
                    <div class="p-5">
                        <div class="flex items-center space-x-1 text-yellow-400 text-sm mb-2">
                            <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i>
                            <span class="text-gray-400 text-xs ml-2">(4.5)</span>
                        </div>
                        <h3 class="font-bold text-lg text-gray-800 mb-2 truncate"><a href="{{ url('san-pham/demo-'.$i) }}" class="hover:text-indigo-600 transition">Smart Watch Series {{ $i }}</a></h3>
                        <div class="flex justify-between items-center">
                            <span class="font-extrabold text-xl text-indigo-600">4.990.000đ</span>
                            <span class="text-sm text-gray-400 line-through">5.990.000đ</span>
                        </div>
                    </div>
                </div>
                @endfor
            </div>
        </div>
    </section>

    <!-- Marketing Banner -->
    <section class="py-12 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="bg-indigo-900 rounded-3xl overflow-hidden shadow-2xl">
                <div class="grid grid-cols-1 md:grid-cols-2 items-center">
                    <div class="p-12 md:p-16">
                        <span class="text-indigo-400 font-semibold tracking-wider uppercase text-sm mb-4 block">Hotsale Cuối Tuần</span>
                        <h2 class="text-3xl md:text-5xl font-bold text-white mb-6">Giảm Gắng Mặt<br>Lên tới 50%</h2>
                        <p class="text-indigo-200 mb-8 text-lg">Chương trình khuyến mãi đặc biệt chỉ diễn ra trong 3 ngày duy nhất. Đừng bỏ lỡ siêu hội mua sắm công nghệ lớn nhất năm.</p>
                        <a href="#" class="inline-block px-8 py-4 bg-yellow-400 text-gray-900 font-bold rounded-lg hover:bg-yellow-300 transition shadow-lg transform hover:-translate-y-1">Khám phá ngay</a>
                    </div>
                    <div class="h-full bg-cover bg-center" style="background-image: url('https://images.unsplash.com/photo-1593640408182-31c70c8268f5?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80'); min-height: 400px;"></div>
                </div>
            </div>
        </div>
    </section>
</x-layout-frontend>