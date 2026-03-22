<x-layout-backend>
    <x-slot:title>Quản lý Thành viên</x-slot:title>

    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-extrabold text-gray-800">Danh sách Thành viên</h1>
        </div>
        <div class="flex space-x-3">
            <a href="{{ route('backend.user.trash') }}" class="bg-red-50 text-red-600 px-4 py-2 rounded-lg text-sm font-medium hover:bg-red-100"><i class="fas fa-trash-alt mr-2"></i> Thùng rác</a>
            <button class="bg-blue-600 text-white px-5 py-2 rounded-lg text-sm font-bold hover:bg-blue-700"><i class="fas fa-plus mr-2"></i> Thêm mới</button>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50 text-gray-500 text-sm uppercase tracking-wider border-b border-gray-100">
                    <th class="px-6 py-4 font-semibold">ID</th>
                    <th class="px-6 py-4 font-semibold">Họ tên</th>
                    <th class="px-6 py-4 font-semibold">Email</th>
                    <th class="px-6 py-4 font-semibold">Điện thoại</th>
                    <th class="px-6 py-4 font-semibold">Vai trò</th>
                    <th class="px-6 py-4 font-semibold text-center">Hành động</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 text-sm text-gray-700">
                @foreach($users as $user)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4 font-medium">{{ $user->id }}</td>
                    <td class="px-6 py-4 font-bold text-gray-800">{{ $user->name }}</td>
                    <td class="px-6 py-4 text-gray-600">{{ $user->email }}</td>
                    <td class="px-6 py-4 text-gray-600">{{ $user->phone }}</td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 rounded text-xs font-bold {{ $user->roles == 'admin' ? 'bg-red-100 text-red-600' : 'bg-green-100 text-green-600' }}">
                            {{ $user->roles == 'admin' ? 'Quản trị' : 'Khách hàng' }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-center space-x-2">
                        <button class="text-blue-500 bg-blue-50 p-2 rounded-lg"><i class="fas fa-edit"></i></button>
                        <button class="text-red-500 bg-red-50 p-2 rounded-lg"><i class="fas fa-trash"></i></button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div class="p-6 border-t border-gray-100">{{ $users->links() }}</div>
    </div>
</x-layout-backend>