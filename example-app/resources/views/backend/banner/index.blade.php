<x-layout-backend>
    <x-slot:title>Quản lý Banner</x-slot:title>

    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-extrabold text-gray-800">Danh sách Banner</h1>
        </div>
        <div class="flex space-x-3">
            <a href="{{ route('backend.banner.trash') }}" class="bg-red-50 text-red-600 px-4 py-2 rounded-lg text-sm font-medium hover:bg-red-100"><i class="fas fa-trash-alt mr-2"></i> Thùng rác</a>
            <button class="bg-blue-600 text-white px-5 py-2 rounded-lg text-sm font-bold hover:bg-blue-700"><i class="fas fa-plus mr-2"></i> Thêm mới</button>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50 text-gray-500 text-sm uppercase tracking-wider border-b border-gray-100">
                    <th class="px-6 py-4 font-semibold">ID</th>
                    <th class="px-6 py-4 font-semibold">Hình ảnh Banner</th>
                    <th class="px-6 py-4 font-semibold">Tên Banner</th>
                    <th class="px-6 py-4 font-semibold">Vị trí</th>
                    <th class="px-6 py-4 font-semibold text-center">Hành động</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 text-sm text-gray-700">
                @foreach($banners as $banner)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4 font-medium">{{ $banner->id }}</td>
                    <td class="px-6 py-4"><img src="{{ asset('images/' . $banner->image) }}" class="h-16 rounded bg-gray-100 object-cover" onerror="this.src='https://via.placeholder.com/150x50'"></td>
                    <td class="px-6 py-4 font-bold text-gray-800">{{ $banner->name }}</td>
                    <td class="px-6 py-4 text-purple-600 font-semibold">{{ $banner->position }}</td>
                    <td class="px-6 py-4 text-center space-x-2">
                        <button class="text-blue-500 bg-blue-50 p-2 rounded-lg"><i class="fas fa-edit"></i></button>
                        <button class="text-red-500 bg-red-50 p-2 rounded-lg"><i class="fas fa-trash"></i></button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div class="p-6 border-t border-gray-100">{{ $banners->links() }}</div>
    </div>
</x-layout-backend>