<x-layout-frontend>
    <x-slot:title>Sản Phẩm - TechStore</x-slot:title>
    
    <!-- Page Header -->
    <div class="bg-gray-100 py-12 border-b border-gray-200">
        <div class="container mx-auto px-4 text-center">
            <h1 class="text-4xl font-bold text-gray-800 mb-4">Tất cả sản phẩm</h1>
            <p class="text-gray-500 max-w-2xl mx-auto">Chất lượng hàng đầu, thiết kế tinh tế. Cùng khám phá bộ sưu tập sản phẩm mới nhất của chúng tôi để nâng tầm trải nghiệm của bạn.</p>
        </div>
    </div>

    <!-- Product Grid Section -->
    <div class="container mx-auto px-4 py-12">
        <div class="flex flex-col md:flex-row gap-8">
            
            <!-- Filters Sidebar -->
            <div class="w-full md:w-1/4">
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 sticky top-4">
                    <h3 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2">Danh mục</h3>
                    <ul class="space-y-3 mb-8">
                        <li>
                            <a href="#" class="flex justify-between items-center text-indigo-600 font-medium">
                                <span>Laptop & Macbook</span>
                                <span class="bg-indigo-50 text-indigo-600 text-xs py-1 px-2 rounded-full">42</span>
                            </a>
                        </li>
                        <li>
                            <a href="#" class="flex justify-between items-center text-gray-600 hover:text-indigo-600 transition">
                                <span>Điện thoại & Smartphone</span>
                                <span class="bg-gray-100 text-gray-500 text-xs py-1 px-2 rounded-full">86</span>
                            </a>
                        </li>
                        <li>
                            <a href="#" class="flex justify-between items-center text-gray-600 hover:text-indigo-600 transition">
                                <span>Âm thanh & Tai nghe</span>
                                <span class="bg-gray-100 text-gray-500 text-xs py-1 px-2 rounded-full">24</span>
                            </a>
                        </li>
                        <li>
                            <a href="#" class="flex justify-between items-center text-gray-600 hover:text-indigo-600 transition">
                                <span>Phụ kiện thông minh</span>
                                <span class="bg-gray-100 text-gray-500 text-xs py-1 px-2 rounded-full">115</span>
                            </a>
                        </li>
                    </ul>

                    <h3 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2">Mức giá</h3>
                    <div class="space-y-3">
                        <label class="flex items-center space-x-3 cursor-pointer">
                            <input type="checkbox" class="form-checkbox h-5 w-5 text-indigo-600 rounded border-gray-300">
                            <span class="text-gray-700">Dưới 5 triệu</span>
                        </label>
                        <label class="flex items-center space-x-3 cursor-pointer">
                            <input type="checkbox" class="form-checkbox h-5 w-5 text-indigo-600 rounded border-gray-300">
                            <span class="text-gray-700">Từ 5 - 10 triệu</span>
                        </label>
                        <label class="flex items-center space-x-3 cursor-pointer">
                            <input type="checkbox" class="form-checkbox h-5 w-5 text-indigo-600 rounded border-gray-300">
                            <span class="text-gray-700">Từ 10 - 20 triệu</span>
                        </label>
                        <label class="flex items-center space-x-3 cursor-pointer">
                            <input type="checkbox" class="form-checkbox h-5 w-5 text-indigo-600 rounded border-gray-300">
                            <span class="text-gray-700">Trên 20 triệu</span>
                        </label>
                    </div>

                    <button class="w-full mt-6 bg-indigo-600 text-white font-semibold py-2 rounded-lg hover:bg-indigo-700 transition">
                        Lọc Sản Phẩm
                    </button>
                </div>
            </div>

            <!-- Products Area -->
            <div class="w-full md:w-3/4">
                <!-- Sorting & View options -->
                <div class="flex justify-between items-center bg-white p-4 rounded-xl shadow-sm border border-gray-100 mb-6">
                    <span class="text-gray-500 text-sm">Hiển thị <span class="font-bold text-gray-800">1-9</span> của 45 sản phẩm</span>
                    <div class="flex items-center space-x-4">
                        <select class="border border-gray-300 text-gray-700 sm:text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2.5 outline-none bg-white">
                            <option>Mới nhất</option>
                            <option>Giá tăng dần</option>
                            <option>Giá giảm dần</option>
                            <option>Bán chạy</option>
                        </select>
                        <div class="hidden sm:flex space-x-2 border-l pl-4 border-gray-200">
                            <button class="text-indigo-600"><i class="fas fa-th-large"></i></button>
                            <button class="text-gray-400 hover:text-indigo-600"><i class="fas fa-list"></i></button>
                        </div>
                    </div>
                </div>

                <!-- grid products -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @for ($i = 1; $i <= 9; $i++)
                    <div class="bg-white rounded-xl border border-gray-100 overflow-hidden shadow-sm hover:shadow-xl transition duration-300 group">
                        <div class="relative overflow-hidden bg-gray-50">
                            <img src="https://images.unsplash.com/photo-1546868871-7041f2a55e12?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60" alt="Product" class="w-full h-56 object-contain p-4 transform group-hover:scale-110 transition duration-500">
                            <div class="absolute inset-0 bg-black bg-opacity-40 opacity-0 group-hover:opacity-100 transition duration-300 flex items-center justify-center space-x-4">
                                <a href="{{ url('san-pham/demo-'.$i) }}" class="w-12 h-12 bg-white text-indigo-600 rounded-full flex items-center justify-center hover:bg-indigo-600 hover:text-white transition shadow-lg text-lg"><i class="fas fa-eye"></i></a>
                                <button class="w-12 h-12 bg-indigo-600 text-white rounded-full flex items-center justify-center hover:bg-indigo-700 transition shadow-lg text-lg"><i class="fas fa-shopping-cart"></i></button>
                            </div>
                            @if($i % 3 == 0)
                                <div class="absolute top-4 left-4 bg-orange-500 text-white text-xs font-bold px-3 py-1 rounded-full">-20%</div>
                            @endif
                        </div>
                        <div class="p-5">
                            <div class="text-sm text-gray-500 mb-1">Thiết bị thông minh</div>
                            <h3 class="font-bold text-lg text-gray-800 mb-2 truncate"><a href="{{ url('san-pham/demo-'.$i) }}" class="hover:text-indigo-600 transition">Sản Phẩm Cao Cấp {{ $i }}</a></h3>
                            <div class="flex items-center space-x-1 text-yellow-400 text-xs mb-3">
                                <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="far fa-star"></i>
                                <span class="text-gray-400 ml-1">(12)</span>
                            </div>
                            <div class="flex justify-between items-center mt-4 pt-4 border-t border-gray-100">
                                <span class="font-bold text-xl text-indigo-600">8.990.000đ</span>
                                @if($i % 3 == 0)
                                    <span class="text-sm text-gray-400 line-through">11.990.000đ</span>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endfor
                </div>

                <!-- Pagination -->
                <div class="flex justify-center mt-12 mb-8">
                    <nav class="flex items-center space-x-2">
                        <button class="w-10 h-10 flex items-center justify-center rounded-lg border border-gray-300 text-gray-500 hover:bg-gray-50"><i class="fas fa-chevron-left"></i></button>
                        <button class="w-10 h-10 flex items-center justify-center rounded-lg bg-indigo-600 text-white font-medium shadow-md">1</button>
                        <button class="w-10 h-10 flex items-center justify-center rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-50 hover:text-indigo-600 font-medium transition">2</button>
                        <button class="w-10 h-10 flex items-center justify-center rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-50 hover:text-indigo-600 font-medium transition">3</button>
                        <span class="text-gray-500">...</span>
                        <button class="w-10 h-10 flex items-center justify-center rounded-lg border border-gray-300 text-gray-500 hover:bg-gray-50"><i class="fas fa-chevron-right"></i></button>
                    </nav>
                </div>

            </div>
        </div>
    </div>
</x-layout-frontend>