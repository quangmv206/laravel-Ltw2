<x-layout-backend>
    <x-slot:title>Quản lý Đơn hàng</x-slot:title>

    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-extrabold text-gray-800">Danh sách Đơn hàng</h1>
        </div>
        <div class="flex space-x-3">
            <a href="{{ route('backend.order.trash') }}" class="bg-red-50 text-red-600 px-4 py-2 rounded-lg text-sm font-medium hover:bg-red-100"><i class="fas fa-trash-alt mr-2"></i> Thùng rác</a>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50 text-gray-500 text-sm uppercase tracking-wider border-b border-gray-100">
                    <th class="px-6 py-4 font-semibold">ID</th>
                    <th class="px-6 py-4 font-semibold">Khách hàng</th>
                    <th class="px-6 py-4 font-semibold">Điện thoại</th>
                    <th class="px-6 py-4 font-semibold">Ngày đặt</th>
                    <th class="px-6 py-4 font-semibold text-center">Hành động</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 text-sm text-gray-700">
                @foreach($orders as $order)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4 font-medium">#OD-{{ $order->id }}</td>
                    <td class="px-6 py-4 font-bold text-gray-800">{{ $order->name ?? $order->delivery_name ?? 'Khách hàng' }}</td>
                    <td class="px-6 py-4 text-gray-600">{{ $order->phone ?? $order->delivery_phone ?? 'N/A' }}</td>
                    <td class="px-6 py-4">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                    <td class="px-6 py-4 text-center space-x-2">
                        <button class="text-green-500 bg-green-50 p-2 rounded-lg" title="Xem chi tiết"><i class="fas fa-eye"></i></button>
                        <button class="text-red-500 bg-red-50 p-2 rounded-lg" title="Xóa"><i class="fas fa-trash"></i></button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div class="p-6 border-t border-gray-100">{{ $orders->links() }}</div>
    </div>
</x-layout-backend>