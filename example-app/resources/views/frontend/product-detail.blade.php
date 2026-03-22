<x-layout-frontend>
    <x-slot:title>Chi Tiết Sản Phẩm - TechStore</x-slot:title>

    <!-- Breadcrumbs -->
    <div class="bg-gray-50 py-4 border-b border-gray-200">
        <div class="container mx-auto px-4">
            <nav class="flex text-sm text-gray-500" aria-label="Breadcrumb">
                <ol class="inline-flex items-center space-x-1 md:space-x-3">
                    <li class="inline-flex items-center">
                        <a href="{{ url('/') }}" class="inline-flex items-center hover:text-indigo-600">
                            <i class="fas fa-home mr-2"></i> Trang chủ
                        </a>
                    </li>
                    <li>
                        <div class="flex items-center">
                            <i class="fas fa-chevron-right text-xs mx-2"></i>
                            <a href="{{ url('san-pham') }}" class="hover:text-indigo-600">Sản phẩm</a>
                        </div>
                    </li>
                    <li aria-current="page">
                        <div class="flex items-center">
                            <i class="fas fa-chevron-right text-xs mx-2"></i>
                            <span class="text-gray-800 font-medium">Apple Watch Series 8</span>
                        </div>
                    </li>
                </ol>
            </nav>
        </div>
    </div>

    <!-- Product Details -->
    <div class="container mx-auto px-4 py-12">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 md:p-10 mb-12">
            <div class="flex flex-col lg:flex-row gap-12">
                
                <!-- Product Image Gallery -->
                <div class="lg:w-1/2">
                    <div class="bg-gray-50 rounded-2xl p-8 mb-4 border border-gray-100 flex items-center justify-center relative overflow-hidden group">
                        <div class="absolute top-4 left-4 bg-red-500 text-white text-xs font-bold px-3 py-1 rounded-full z-10">-15%</div>
                        <img src="https://images.unsplash.com/photo-1546868871-7041f2a55e12?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80" alt="Apple Watch Series 8" class="w-full h-96 object-contain transform hover:scale-110 transition duration-500 cursor-zoom-in">
                    </div>
                    <!-- Thumbnails -->
                    <div class="grid grid-cols-4 gap-4">
                        <div class="bg-gray-50 rounded-xl p-2 border-2 border-indigo-600 cursor-pointer">
                            <img src="https://images.unsplash.com/photo-1546868871-7041f2a55e12?ixlib=rb-1.2.1&auto=format&fit=crop&w=200&q=60" alt="thumb1" class="w-full h-20 object-contain">
                        </div>
                        <div class="bg-gray-50 rounded-xl p-2 border border-gray-200 cursor-pointer hover:border-indigo-400 transition">
                            <img src="https://images.unsplash.com/photo-1524805444758-089113d48a6d?ixlib=rb-1.2.1&auto=format&fit=crop&w=200&q=60" alt="thumb2" class="w-full h-20 object-contain">
                        </div>
                        <div class="bg-gray-50 rounded-xl p-2 border border-gray-200 cursor-pointer hover:border-indigo-400 transition">
                            <img src="https://images.unsplash.com/photo-1510557880182-3d4d3cba35a5?ixlib=rb-1.2.1&auto=format&fit=crop&w=200&q=60" alt="thumb3" class="w-full h-20 object-contain">
                        </div>
                        <div class="bg-gray-50 rounded-xl p-2 border border-gray-200 cursor-pointer hover:border-indigo-400 transition">
                            <img src="https://images.unsplash.com/photo-1579586337278-3befd40fd17a?ixlib=rb-1.2.1&auto=format&fit=crop&w=200&q=60" alt="thumb4" class="w-full h-20 object-contain">
                        </div>
                    </div>
                </div>

                <!-- Product Info -->
                <div class="lg:w-1/2">
                    <span class="text-sm text-indigo-600 font-bold tracking-wider uppercase">Thiết bị thông minh</span>
                    <h1 class="text-3xl md:text-4xl font-extrabold text-gray-900 mt-2 mb-4 leading-tight">Apple Watch Series 8 Aluminum Case</h1>
                    
                    <div class="flex items-center space-x-4 mb-6">
                        <div class="flex text-yellow-400">
                            <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i>
                        </div>
                        <span class="text-gray-500 text-sm border-l pl-4 border-gray-300">128 Đánh giá</span>
                        <span class="text-green-500 bg-green-50 px-2 py-1 rounded text-sm font-semibold"><i class="fas fa-check-circle mr-1"></i> Còn hàng</span>
                    </div>

                    <div class="mb-6 flex items-end space-x-4">
                        <span class="text-4xl font-bold text-indigo-700">9.990.000đ</span>
                        <span class="text-xl text-gray-400 line-through mb-1">11.990.000đ</span>
                    </div>

                    <p class="text-gray-600 mb-8 leading-relaxed">
                        Apple Watch Series 8 có các cảm biến sức khỏe tiên tiến và các bài tập mạnh mẽ. Thiết kế hiện đại với viền màn hình siêu mỏng, mang lại cảm giác sang trọng và đẳng cấp cho người dùng. Kính cường lực vát cong cong tuyệt đẹp.
                    </p>

                    <div class="mb-8 p-4 bg-indigo-50 border border-indigo-100 rounded-xl">
                        <h4 class="font-bold text-indigo-800 mb-2 flex items-center"><i class="fas fa-gift mr-2"></i> Khuyến mãi nổi bật</h4>
                        <ul class="text-sm text-indigo-700 space-y-2">
                            <li><i class="fas fa-check-circle text-indigo-400 mr-2"></i> Tặng dây đeo thể thao thay thế trị giá 500k.</li>
                            <li><i class="fas fa-check-circle text-indigo-400 mr-2"></i> Giảm 20% khi mua kèm tai nghe AirPods.</li>
                            <li><i class="fas fa-check-circle text-indigo-400 mr-2"></i> Miễn phí giao hàng toàn quốc.</li>
                        </ul>
                    </div>

                    <div class="mb-8">
                        <h4 class="font-semibold text-gray-900 mb-3">Màu sắc</h4>
                        <div class="flex space-x-3">
                            <button class="w-10 h-10 rounded-full bg-gray-900 ring-2 ring-indigo-600 ring-offset-2"></button>
                            <button class="w-10 h-10 rounded-full bg-gray-200 border border-gray-300 hover:ring-2 ring-gray-400 ring-offset-2 transition"></button>
                            <button class="w-10 h-10 rounded-full bg-red-800 border border-gray-300 hover:ring-2 ring-red-400 ring-offset-2 transition"></button>
                            <button class="w-10 h-10 rounded-full bg-pink-100 border border-gray-300 hover:ring-2 ring-pink-400 ring-offset-2 transition"></button>
                        </div>
                    </div>

                    <div class="flex space-x-4 mb-8">
                        <div class="flex items-center border border-gray-300 rounded-lg w-32">
                            <button class="px-3 py-3 text-gray-600 hover:text-indigo-600 transition"><i class="fas fa-minus"></i></button>
                            <input type="text" class="w-full text-center font-semibold text-gray-900 focus:outline-none" value="1">
                            <button class="px-3 py-3 text-gray-600 hover:text-indigo-600 transition"><i class="fas fa-plus"></i></button>
                        </div>
                        <button class="flex-1 bg-indigo-600 text-white font-bold py-3 px-6 rounded-lg hover:bg-indigo-700 transition shadow-lg flex justify-center items-center">
                            <i class="fas fa-shopping-cart mr-2"></i> Thêm vào giỏ
                        </button>
                        <button class="w-14 h-14 bg-gray-100 text-gray-600 rounded-lg flex items-center justify-center hover:bg-red-50 hover:text-red-500 transition border border-gray-200">
                            <i class="fas fa-heart text-xl"></i>
                        </button>
                    </div>

                    <div class="flex items-center space-x-6 border-t border-gray-200 pt-6">
                        <span class="text-sm font-semibold text-gray-900">Chia sẻ:</span>
                        <div class="flex space-x-4 text-gray-500">
                            <a href="#" class="hover:text-blue-600 text-lg transition"><i class="fab fa-facebook-f"></i></a>
                            <a href="#" class="hover:text-blue-400 text-lg transition"><i class="fab fa-twitter"></i></a>
                            <a href="#" class="hover:text-red-600 text-lg transition"><i class="fab fa-pinterest-p"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Tabs Description -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="border-b border-gray-200">
                <nav class="flex">
                    <button class="px-8 py-4 font-bold text-indigo-600 border-b-2 border-indigo-600 bg-indigo-50/30">Mô tả sản phẩm</button>
                    <button class="px-8 py-4 font-medium text-gray-500 hover:text-gray-700 hover:bg-gray-50 transition">Đánh giá (128)</button>
                    <button class="px-8 py-4 font-medium text-gray-500 hover:text-gray-700 hover:bg-gray-50 transition">Thông số kỹ thuật</button>
                </nav>
            </div>
            <div class="p-8 prose prose-indigo max-w-none text-gray-600">
                <h3 class="text-xl font-bold text-gray-800 mb-4">Màn hình lớn luôn bật. Nhìn là thấy ngay. Càng làm được nhiều.</h3>
                <p class="mb-6">Màn hình luôn bật tuyệt đẹp của Apple Watch Series 8 giúp mặt đồng hồ sắc nét ở mọi góc độ. Các viền màn hình siêu mỏng nối liền đường cong với bộ vỏ. Không chỉ giúp thiết kế trở nên liền mạch, viền màn hình mỏng hơn còn nhường chỗ cho diện tích hiển thị, giúp đem tới màn hình lớn.</p>
                <img src="https://images.unsplash.com/photo-1544117519-31a4b719223d?ixlib=rb-1.2.1&auto=format&fit=crop&w=1200&q=80" alt="Apple Watch Feature" class="rounded-xl mb-6 w-full h-80 object-cover">
                <h3 class="text-xl font-bold text-gray-800 mb-4">Sức khoẻ của bạn với hàng loạt cảm biến</h3>
                <p>Cảm biến đo nhiệt độ. Cảm biến nhịp tim quang học. Ứng dụng ECG. Và lượng lớn các ứng dụng được cài đặt sẵn giúp bạn theo dõi sức khoẻ hiệu quả hơn, chủ động mọi lúc mọi nơi.</p>
            </div>
        </div>
    </div>
</x-layout-frontend>