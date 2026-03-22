<x-layout-backend>
    <x-slot:title>Quản lý Liên hệ</x-slot:title>

    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-extrabold text-gray-800">Tin nhắn Liên hệ</h1>
        </div>
        <div class="flex space-x-3">
            <a href="{{ route('backend.contact.trash') }}" class="bg-red-50 text-red-600 px-4 py-2 rounded-lg text-sm font-medium hover:bg-red-100"><i class="fas fa-trash-alt mr-2"></i> Thùng rác</a>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50 text-gray-500 text-sm uppercase tracking-wider border-b border-gray-100">
                    <th class="px-6 py-4 font-semibold">ID</th>
                    <th class="px-6 py-4 font-semibold">Người gửi</th>
                    <th class="px-6 py-4 font-semibold">Email</th>
                    <th class="px-6 py-4 font-semibold">Tiêu đề (Title)</th>
                    <th class="px-6 py-4 font-semibold text-center">Hành động</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 text-sm text-gray-700">
                @foreach($contacts as $contact)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4 font-medium">{{ $contact->id }}</td>
                    <td class="px-6 py-4 font-bold text-gray-800">{{ $contact->name ?? 'Khách' }}</td>
                    <td class="px-6 py-4 text-blue-500">{{ $contact->email ?? 'N/A' }}</td>
                    <td class="px-6 py-4 text-gray-600">{{ $contact->title ?? 'Không có tiêu đề' }}</td>
                    <td class="px-6 py-4 text-center space-x-2">
                        <button class="text-green-500 bg-green-50 p-2 rounded-lg" title="Trả lời/Xem"><i class="fas fa-eye"></i></button>
                        <button class="text-red-500 bg-red-50 p-2 rounded-lg" title="Xóa"><i class="fas fa-trash"></i></button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div class="p-6 border-t border-gray-100">{{ $contacts->links() }}</div>
    </div>
</x-layout-backend>