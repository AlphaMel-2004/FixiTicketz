<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-white leading-tight">
                {{ __('Users') }}
            </h2>
            <button x-data="" x-on:click="$dispatch('open-modal', 'create-user')" class="btn-primary">
                Create User
            </button>
        </div>
    </x-slot>

    <div class="card overflow-x-auto" x-data="{ deleteUrl: '' }">
        <table class="w-full text-left text-gray-300">
            <thead class="text-xs text-gray-400 uppercase bg-gray-800">
                <tr>
                    <th class="px-6 py-3">ID</th>
                    <th class="px-6 py-3">Name</th>
                    <th class="px-6 py-3">Email</th>
                    <th class="px-6 py-3">Role</th>
                    <th class="px-6 py-3">Status</th>
                    <th class="px-6 py-3">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                    <tr class="border-b border-gray-800 hover:bg-gray-800 transition-colors">
                        <td class="px-6 py-4">{{ $user->id }}</td>
                        <td class="px-6 py-4 font-medium text-white">{{ $user->name }}</td>
                        <td class="px-6 py-4">{{ $user->email }}</td>
                        <td class="px-6 py-4 uppercase">{{ $user->role }}</td>
                        <td class="px-6 py-4">
                            <span class="badge {{ $user->is_active ? 'bg-green-600' : 'bg-red-600' }}">
                                {{ $user->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 flex space-x-2">
                            <a href="{{ route('admin.users.edit', $user) }}" class="text-blue-400 hover:text-blue-300">Edit</a>
                            <button 
                                x-on:click="deleteUrl = '{{ route('admin.users.destroy', $user) }}'; $dispatch('open-modal', 'confirm-delete')"
                                class="text-red-400 hover:text-red-300"
                            >
                                Delete
                            </button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Create User Modal -->
        <x-modal name="create-user" :show="$errors->any()" focusable>
            <div class="p-6">
                <h2 class="text-lg font-medium text-white mb-4">Create User</h2>
                <form method="POST" action="{{ route('admin.users.store') }}">
                    @csrf
                    <div class="mb-4">
                        <label class="block text-gray-400 text-sm font-bold mb-2">Name</label>
                        <input type="text" name="name" class="input-field" required value="{{ old('name') }}">
                        @error('name') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-400 text-sm font-bold mb-2">Email</label>
                        <input type="email" name="email" class="input-field" required value="{{ old('email') }}">
                        @error('email') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-400 text-sm font-bold mb-2">Password</label>
                        <input type="password" name="password" class="input-field" required>
                        @error('password') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-400 text-sm font-bold mb-2">Confirm Password</label>
                        <input type="password" name="password_confirmation" class="input-field" required>
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-400 text-sm font-bold mb-2">Role</label>
                        <select name="role" class="input-field" required>
                            <option value="user" {{ old('role') == 'user' ? 'selected' : '' }}>User</option>
                            <option value="staff" {{ old('role') == 'staff' ? 'selected' : '' }}>Staff</option>
                            <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                        </select>
                        @error('role') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>
                    <div class="flex justify-end gap-2">
                        <button type="button" x-on:click="$dispatch('close-modal', 'create-user')" class="btn-secondary">Cancel</button>
                        <button type="submit" class="btn-primary">Create</button>
                    </div>
                </form>
            </div>
        </x-modal>

        <!-- Delete Confirmation Modal -->
        <x-modal name="confirm-delete" focusable>
            <div class="p-6">
                <h2 class="text-lg font-medium text-white">Delete User</h2>
                <p class="mt-1 text-sm text-gray-400">Are you sure you want to delete this user? This action cannot be undone.</p>
                <div class="mt-6 flex justify-end gap-2">
                    <button type="button" x-on:click="$dispatch('close-modal', 'confirm-delete')" class="btn-secondary">Cancel</button>
                    <form method="POST" :action="deleteUrl">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded transition-colors">Delete</button>
                    </form>
                </div>
            </div>
        </x-modal>
    </div>
</x-app-layout>
