<x-layout-backend>
    <x-slot:title>Quản lý Thương hiệu</x-slot:title>

    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-extrabold text-gray-800">Danh sách Thương hiệu</h1>
        </div>
        <div class="flex space-x-3">
            <a href="{{ route('backend.brand.trash') }}" class="bg-red-50 text-red-600 px-4 py-2 rounded-lg text-sm font-medium hover:bg-red-100"><i class="fas fa-trash-alt mr-2"></i> Thùng rác</a>
            <button class="bg-blue-600 text-white px-5 py-2 rounded-lg text-sm font-bold hover:bg-blue-700"><i class="fas fa-plus mr-2"></i> Thêm mới</button>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50 text-gray-500 text-sm uppercase tracking-wider border-b border-gray-100">
                    <th class="px-6 py-4 font-semibold">ID</th>
                    <th class="px-6 py-4 font-semibold">Hình ảnh</th>
                    <th class="px-6 py-4 font-semibold">Tên thương hiệu</th>
                    <th class="px-6 py-4 font-semibold">Đường dẫn</th>
                    <th class="px-6 py-4 font-semibold text-center">Hành động</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 text-sm text-gray-700">
                @foreach($brands as $brand)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4 font-medium">{{ $brand->id }}</td>
                    <td class="px-6 py-4"><img src="{{ asset('images/' . $brand->image) }}" class="w-12 h-12 rounded bg-gray-100 object-cover" onerror="this.src='https://via.placeholder.com/50'"></td>
                    <td class="px-6 py-4 font-bold text-gray-800">{{ $brand->name }}</td>
                    <td class="px-6 py-4 text-gray-500">{{ $brand->slug }}</td>
                    <td class="px-6 py-4 text-center space-x-2">
                        <button class="text-blue-500 bg-blue-50 p-2 rounded-lg"><i class="fas fa-edit"></i></button>
                        <button class="text-red-500 bg-red-50 p-2 rounded-lg"><i class="fas fa-trash"></i></button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div class="p-6 border-t border-gray-100">{{ $brands->links() }}</div>
    </div>
</x-layout-backend>