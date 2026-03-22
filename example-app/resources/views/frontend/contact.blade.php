<x-layout-frontend>
    <x-slot:title>Liên Hệ - TechStore</x-slot:title>
    
    <!-- Hero / Header -->
    <div class="bg-indigo-700 py-16 text-center text-white relative overflow-hidden">
        <div class="relative z-10 container mx-auto px-4">
            <h1 class="text-4xl md:text-5xl font-extrabold mb-4">Kết Nối Với TechStore</h1>
            <p class="text-indigo-200 text-lg max-w-2xl mx-auto">Chúng tôi luôn sẵn sàng lắng nghe và trả lời mọi thắc mắc của bạn 24/7. Xin vui lòng liên hệ nếu bạn cần hỗ trợ hoặc tư vấn mua sắm.</p>
        </div>
        <!-- Decorative bg -->
        <div class="absolute inset-0 bg-gradient-to-br from-indigo-800 to-purple-800 opacity-90"></div>
        <div class="absolute -top-24 -right-24 w-96 h-96 rounded-full bg-white opacity-10"></div>
        <div class="absolute -bottom-24 -left-24 w-72 h-72 rounded-full bg-indigo-500 opacity-20"></div>
    </div>

    <div class="container mx-auto px-4 py-16 -mt-10 relative z-20">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-16">
            <!-- Contact info card 1 -->
            <div class="bg-white rounded-2xl shadow-lg p-8 transform hover:-translate-y-2 transition duration-300 border border-gray-100 flex flex-col items-center text-center">
                <div class="w-20 h-20 bg-blue-50 text-blue-600 rounded-full flex items-center justify-center text-3xl mb-6 shadow-sm"><i class="fas fa-map-marker-alt"></i></div>
                <h3 class="text-xl font-bold text-gray-800 mb-2">Đến Trực Tiếp</h3>
                <p class="text-gray-500 mb-4">Mua sắm trực tiếp với trải nghiệm tuyệt vời nhất</p>
                <a href="#" class="font-semibold text-indigo-600 hover:text-indigo-800 transition">Số 123, Đại lộ Lê Lợi, Q1, TP.HCM</a>
            </div>

            <!-- Contact info card 2 -->
            <div class="bg-white rounded-2xl shadow-lg p-8 transform hover:-translate-y-2 transition duration-300 border border-gray-100 flex flex-col items-center text-center scale-105 border-indigo-100 ring-2 ring-indigo-50">
                <div class="w-20 h-20 bg-indigo-50 text-indigo-600 rounded-full flex items-center justify-center text-3xl mb-6 shadow-sm"><i class="fas fa-phone-alt"></i></div>
                <h3 class="text-xl font-bold text-gray-800 mb-2">Gọi Cho Chúng Tôi</h3>
                <p class="text-gray-500 mb-4">Hỗ trợ hotline miễn phí 24/7</p>
                <a href="tel:1900123456" class="font-extrabold text-2xl text-indigo-600 hover:text-indigo-800 transition block">1900 123 456</a>
            </div>

            <!-- Contact info card 3 -->
            <div class="bg-white rounded-2xl shadow-lg p-8 transform hover:-translate-y-2 transition duration-300 border border-gray-100 flex flex-col items-center text-center">
                <div class="w-20 h-20 bg-purple-50 text-purple-600 rounded-full flex items-center justify-center text-3xl mb-6 shadow-sm"><i class="fas fa-envelope"></i></div>
                <h3 class="text-xl font-bold text-gray-800 mb-2">Email Cho TechStore</h3>
                <p class="text-gray-500 mb-4">Chăm sóc khách hàng, hợp tác & phản hồi</p>
                <a href="mailto:support@techstore.vn" class="font-semibold text-indigo-600 hover:text-indigo-800 transition">support@techstore.vn</a>
            </div>
        </div>

        <div class="bg-white rounded-3xl shadow-xl overflow-hidden mb-12 border border-gray-100">
            <div class="grid grid-cols-1 lg:grid-cols-2">
                <!-- Form Area -->
                <div class="p-10 lg:p-16">
                    <h2 class="text-3xl font-bold text-gray-800 mb-2">Gửi Tin Nhắn</h2>
                    <p class="text-gray-500 mb-8">Hãy điền thông tin và lời nhắn, chúng tôi sẽ phản hồi sớm nhất có thể.</p>

                    @session('status')
                        <div class="p-4 mb-6 bg-green-50 border-l-4 border-green-500 text-green-700 rounded-r-lg shadow-sm flex items-center">
                            <i class="fas fa-check-circle mr-3 text-2xl"></i> {{ $value ?? 'Tin nhắn của bạn đã được gửi thành công!' }}
                        </div>
                    @endsession

                    <form action="{{ url('lien-he') }}" method="POST" class="space-y-6">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Họ và tên *</label>
                                <input type="text" id="name" name="name" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition shadow-sm text-gray-900 bg-gray-50 focus:bg-white" placeholder="Nguyễn Văn A">
                            </div>
                            <div>
                                <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">Số điện thoại *</label>
                                <input type="tel" id="phone" name="phone" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition shadow-sm text-gray-900 bg-gray-50 focus:bg-white" placeholder="09xx xxx xxx">
                            </div>
                        </div>
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email *</label>
                            <input type="email" id="email" name="email" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition shadow-sm text-gray-900 bg-gray-50 focus:bg-white" placeholder="email@example.com">
                        </div>
                        <div>
                            <label for="subject" class="block text-sm font-medium text-gray-700 mb-2">Chủ đề</label>
                            <select id="subject" name="subject" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition shadow-sm text-gray-700 bg-gray-50 focus:bg-white">
                                <option>Hỗ trợ sản phẩm / Kỹ thuật</option>
                                <option>Tư vấn bán hàng</option>
                                <option>Chính sách bảo hành</option>
                                <option>Góp ý / Phản ánh dịch vụ</option>
                                <option>Hợp tác kinh doanh</option>
                            </select>
                        </div>
                        <div>
                            <label for="message" class="block text-sm font-medium text-gray-700 mb-2">Nội dung *</label>
                            <textarea id="message" name="message" rows="5" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition shadow-sm text-gray-900 bg-gray-50 focus:bg-white resize-none" placeholder="Xin chào, tôi muốn hỏi về..."></textarea>
                        </div>
                        <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-4 rounded-lg shadow-lg transform hover:-translate-y-0.5 transition duration-300 flex justify-center items-center text-lg">
                            <i class="fas fa-paper-plane mr-2"></i> Gửi Tin Nhắn
                        </button>
                    </form>
                </div>
                
                <!-- Map / Illustration Area -->
                <div class="bg-gray-100 flex justify-center items-center relative overflow-hidden min-h-[400px]">
                    <div class="absolute inset-0 bg-indigo-900/10"></div>
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3919.4946681007846!2d106.69947931480063!3d10.773374262193561!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31752f4738520bfd%3A0x6739b6b9ad5a3311!2zQ2jhu6MgQuG6v24gVGjDoG5o!5e0!3m2!1svi!2s!4v1677218684617!5m2!1svi!2s" 
                        width="100%" 
                        height="100%" 
                        style="border:0; position: absolute; inset:0;" 
                        allowfullscreen="" 
                        loading="lazy" 
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
            </div>
        </div>
    </div>
</x-layout-frontend>