<x-layout-backend>
    <x-slot:title>Quản lý Danh mục</x-slot:title>

    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-extrabold text-gray-800">Danh sách Danh mục</h1>
            <p class="text-sm text-gray-500 mt-1">Quản lý các nhóm phân loại sản phẩm.</p>
        </div>
        <div class="flex space-x-3">
            <a href="{{ route('backend.category.trash') }}" class="bg-red-50 text-red-600 px-4 py-2 rounded-lg shadow-sm border border-red-100 hover:bg-red-100 transition flex items-center text-sm font-medium">
                <i class="fas fa-trash-alt mr-2"></i> Thùng rác
            </a>
            <button class="bg-blue-600 text-white px-5 py-2 rounded-lg shadow-md hover:bg-blue-700 transition flex items-center text-sm font-bold">
                <i class="fas fa-plus mr-2"></i> Thêm mới
            </button>
        </div>
    </div>

    <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 mb-6 flex justify-between items-center">
        <form action="" method="GET" class="flex space-x-4 w-full max-w-2xl">
            <input type="text" name="keyword" value="{{ request('keyword') }}" placeholder="Tìm tên danh mục..." class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:ring-blue-500 focus:border-blue-500 text-sm outline-none">
            <button type="submit" class="bg-gray-800 text-white px-6 py-2 rounded-lg text-sm font-medium hover:bg-gray-900 transition">
                Tìm kiếm
            </button>
        </form>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50 text-gray-500 text-sm uppercase tracking-wider border-b border-gray-100">
                    <th class="px-6 py-4 font-semibold">ID</th>
                    <th class="px-6 py-4 font-semibold">Hình ảnh</th>
                    <th class="px-6 py-4 font-semibold">Tên danh mục</th>
                    <th class="px-6 py-4 font-semibold">Đường dẫn (Slug)</th>
                    <th class="px-6 py-4 font-semibold text-center">Hành động</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 text-sm text-gray-700">
                @foreach($categories as $category)
                <tr class="hover:bg-gray-50 transition duration-150">
                    <td class="px-6 py-4 font-medium">{{ $category->id }}</td>
                    <td class="px-6 py-4">
                        <img src="{{ asset('images/' . $category->image) }}" alt="img" class="w-12 h-12 rounded bg-gray-100 object-cover border border-gray-200" onerror="this.src='https://via.placeholder.com/50'">
                    </td>
                    <td class="px-6 py-4 font-bold text-gray-800">{{ $category->name }}</td>
                    <td class="px-6 py-4 text-gray-500">{{ $category->slug }}</td>
                    <td class="px-6 py-4 text-center space-x-2">
                        <button class="text-blue-500 hover:text-blue-700 bg-blue-50 p-2 rounded-lg transition"><i class="fas fa-edit"></i></button>
                        <button class="text-red-500 hover:text-red-700 bg-red-50 p-2 rounded-lg transition"><i class="fas fa-trash"></i></button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="p-6 border-t border-gray-100">
            {{ $categories->links() }}
        </div>
    </div>
</x-layout-backend>