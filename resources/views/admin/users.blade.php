<x-admin-layout>
    <x-slot:title>Kelola User - PaperMe</x-slot:title>

    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Manajemen User</h2>
    </div>

    <div class="bg-white shadow-md rounded-xl overflow-hidden border border-gray-200">
        <table class="w-full text-left">
            <thead class="bg-gray-50 border-b">
                <tr>
                    <th class="p-4 font-bold text-gray-600">Nama</th>
                    <th class="p-4 font-bold text-gray-600">Email</th>
                    <th class="p-4 font-bold text-gray-600 text-center">Role</th>
                    <th class="p-4 font-bold text-gray-600 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($users as $user)
                <tr class="hover:bg-gray-50 transition">
                    <td class="p-4 font-medium">{{ $user->name }}</td>
                    <td class="p-4 text-gray-500">{{ $user->email }}</td>
                    <td class="p-4 text-center">
                        <span class="px-3 py-1 rounded-full text-xs font-black uppercase {{ $user->role == 'admin' ? 'bg-purple-100 text-purple-700' : 'bg-gray-100 text-gray-700' }}">
                            {{ $user->role }}
                        </span>
                    </td>
                    <td class="p-4 text-right flex justify-end gap-2">
                        <form action="{{ route('admin.users.updateRole', $user->id) }}" method="POST">
                            @csrf @method('PATCH')
                            <button class="text-xs font-bold text-blue-600 hover:underline">Tukar Role</button>
                        </form>
                        <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Hapus user ini?')">
                            @csrf @method('DELETE')
                            <button class="text-xs font-bold text-red-600 hover:underline">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-admin-layout>
