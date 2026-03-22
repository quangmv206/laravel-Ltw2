<x-layout-backend>
    <x-slot:title>Bảng Điều Khiển - Admin Pro</x-slot:title>

    <div class="mb-8 flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-extrabold text-gray-800">Tổng quan</h1>
            <p class="text-sm text-gray-500 mt-1">Chào mừng quay trở lại, Admin! Hệ thống đang hoạt động tối ưu.</p>
        </div>
        <div class="flex space-x-3">
            <button class="bg-white border border-gray-200 text-gray-600 px-4 py-2 rounded-lg shadow-sm hover:bg-gray-50 hover:text-blue-600 transition flex items-center text-sm font-medium">
                <i class="far fa-calendar-alt mr-2"></i> Hôm nay
            </button>
            <button class="bg-blue-600 text-white px-5 py-2 rounded-lg shadow-md hover:bg-blue-700 transition flex items-center text-sm font-bold">
                <i class="fas fa-file-export mr-2"></i> Xuất Báo Cáo
            </button>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Stat Card 1 -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 relative overflow-hidden group">
            <div class="flex justify-between items-start">
                <div>
                    <h3 class="text-gray-500 text-sm font-semibold mb-1 uppercase tracking-wider">Tổng Doanh Thu</h3>
                    <div class="text-3xl font-black text-gray-800">234.5M</div>
                </div>
                <div class="p-3 bg-green-100 text-green-600 rounded-xl group-hover:scale-110 transition duration-300 shadow-sm">
                    <i class="fas fa-dollar-sign text-xl w-5 h-5 flex justify-center items-center"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center text-sm">
                <span class="text-green-500 flex items-center font-bold">
                    <i class="fas fa-arrow-up mr-1 text-xs"></i> 12.5%
                </span>
                <span class="text-gray-400 ml-2">so với tháng trước</span>
            </div>
            <div class="absolute -bottom-6 -right-6 w-24 h-24 bg-green-50 rounded-full opacity-50"></div>
        </div>

        <!-- Stat Card 2 -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 relative overflow-hidden group">
            <div class="flex justify-between items-start">
                <div>
                    <h3 class="text-gray-500 text-sm font-semibold mb-1 uppercase tracking-wider">Đơn Hàng Mới</h3>
                    <div class="text-3xl font-black text-gray-800">1,245</div>
                </div>
                <div class="p-3 bg-blue-100 text-blue-600 rounded-xl group-hover:scale-110 transition duration-300 shadow-sm">
                    <i class="fas fa-shopping-bag text-xl w-5 h-5 flex justify-center items-center"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center text-sm">
                <span class="text-green-500 flex items-center font-bold">
                    <i class="fas fa-arrow-up mr-1 text-xs"></i> 8.2%
                </span>
                <span class="text-gray-400 ml-2">so với tuần tước</span>
            </div>
            <div class="absolute -bottom-6 -right-6 w-24 h-24 bg-blue-50 rounded-full opacity-50"></div>
        </div>

        <!-- Stat Card 3 -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 relative overflow-hidden group">
            <div class="flex justify-between items-start">
                <div>
                    <h3 class="text-gray-500 text-sm font-semibold mb-1 uppercase tracking-wider">Khách Hàng</h3>
                    <div class="text-3xl font-black text-gray-800">8,943</div>
                </div>
                <div class="p-3 bg-purple-100 text-purple-600 rounded-xl group-hover:scale-110 transition duration-300 shadow-sm">
                    <i class="fas fa-users text-xl w-5 h-5 flex justify-center items-center"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center text-sm">
                <span class="text-purple-500 flex items-center font-bold">
                    <i class="fas fa-equals mr-1 text-xs"></i> 0.0%
                </span>
                <span class="text-gray-400 ml-2">so với tháng trước</span>
            </div>
            <div class="absolute -bottom-6 -right-6 w-24 h-24 bg-purple-50 rounded-full opacity-50"></div>
        </div>

        <!-- Stat Card 4 -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 relative overflow-hidden group">
            <div class="flex justify-between items-start">
                <div>
                    <h3 class="text-gray-500 text-sm font-semibold mb-1 uppercase tracking-wider">Lượt Truy Cập</h3>
                    <div class="text-3xl font-black text-gray-800">45.2K</div>
                </div>
                <div class="p-3 bg-orange-100 text-orange-600 rounded-xl group-hover:scale-110 transition duration-300 shadow-sm">
                    <i class="fas fa-chart-line text-xl w-5 h-5 flex justify-center items-center"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center text-sm">
                <span class="text-red-500 flex items-center font-bold">
                    <i class="fas fa-arrow-down mr-1 text-xs"></i> 2.4%
                </span>
                <span class="text-gray-400 ml-2">so với hôm qua</span>
            </div>
            <div class="absolute -bottom-6 -right-6 w-24 h-24 bg-orange-50 rounded-full opacity-50"></div>
        </div>
    </div>

    <!-- Charts & Tables Zone -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        
        <!-- Big Chart -->
        <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-xl font-bold text-gray-800">Biểu đồ doanh số</h2>
                <select class="border-gray-300 rounded-lg text-sm bg-gray-50 focus:ring-blue-500 focus:border-blue-500 py-1.5 outline-none px-3">
                    <option>7 ngày gần đây</option>
                    <option>Tháng này</option>
                    <option>Năm nay</option>
                </select>
            </div>
            
            <!-- Mock Chart Graphic -->
            <div class="h-72 w-full bg-slate-50 rounded-xl border border-dashed border-gray-200 flex items-end pb-8 px-6 space-x-4 relative">
                <!-- Y-axis -->
                <div class="absolute top-4 bottom-8 left-4 flex flex-col justify-between text-xs text-gray-400 font-medium">
                    <span>100k</span><span>75k</span><span>50k</span><span>25k</span><span>0</span>
                </div>
                <!-- Bars -->
                <div class="flex-1 ml-6 flex items-end justify-between h-56 group/chart relative">
                    <!-- Helper lines -->
                    <div class="absolute w-full h-px bg-gray-200 bottom-0"></div>
                    <div class="absolute w-full h-px bg-gray-100 bottom-1/4"></div>
                    <div class="absolute w-full h-px bg-gray-100 bottom-2/4"></div>
                    <div class="absolute w-full h-px bg-gray-100 bottom-3/4"></div>
                    <div class="absolute w-full h-px bg-gray-100 top-0"></div>
                    
                    @foreach([40, 60, 30, 80, 50, 90, 70] as $h)
                    <div class="w-1/12 bg-blue-100 hover:bg-blue-600 rounded-t-lg transition-all duration-300 relative z-10 mx-1 group/bar cursor-pointer grid content-end" style="height: {{ $h }}%; border-top: 4px solid #3b82f6;">
                        <div class="opacity-0 group-hover/bar:opacity-100 absolute -top-10 left-1/2 transform -translate-x-1/2 bg-gray-800 text-white text-xs px-2 py-1 rounded shadow pointer-events-none transition">
                            {{ $h * 1.5 }}k
                        </div>
                    </div>   
                    @endforeach
                </div>
                <!-- X-axis -->
                <div class="absolute bottom-2 left-10 right-6 flex justify-between text-xs text-gray-400 font-medium">
                    <span>T2</span><span>T3</span><span>T4</span><span>T5</span><span>T6</span><span>T7</span><span>CN</span>
                </div>
            </div>
        </div>

        <!-- Recent Activities / Fast Tasks -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <h2 class="text-xl font-bold text-gray-800 mb-6">Đơn Hàng Mới Nhất</h2>
            
            <div class="space-y-4">
                @for ($i = 1; $i <= 5; $i++)
                <div class="flex items-center justify-between border-b border-gray-100 pb-4 last:border-0 last:pb-0">
                    <div class="flex items-center space-x-4">
                        <div class="w-10 h-10 rounded-full bg-gray-100 flex items-center justify-center font-bold text-gray-600 border border-gray-200">
                            {{ chr(64 + $i) }}
                        </div>
                        <div>
                            <h4 class="text-sm font-semibold text-gray-800 hover:text-blue-600 transition cursor-pointer">Khách Hàng {{ $i }}</h4>
                            <p class="text-xs text-gray-500">Mã: #OD-{{ 1000 + $i }}</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <div class="text-sm font-bold text-gray-800">{{ number_format($i * 499000, 0, ',', '.') }}đ</div>
                        <span class="text-[10px] font-bold px-2 py-0.5 rounded-full {{ $i%2==0 ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                            {{ $i%2==0 ? 'Đã Thanh Toán' : 'Chờ Xử Lý' }}
                        </span>
                    </div>
                </div>
                @endfor
            </div>

            <button class="w-full mt-6 py-2 border border-gray-200 text-blue-600 font-semibold rounded-lg hover:bg-blue-50 transition text-sm">
                Xem Tất Cả Đơn Hàng
            </button>
        </div>
    </div>
</x-layout-backend>
