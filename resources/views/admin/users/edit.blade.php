<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ __('Edit User') }}
        </h2>
    </x-slot>

    <div class="card max-w-2xl mx-auto">
        <form method="POST" action="{{ route('admin.users.update', $user) }}">
            @csrf
            @method('PUT')
            <div class="mb-4">
                <label class="block text-gray-400 text-sm font-bold mb-2">Name</label>
                <input type="text" name="name" class="input-field" value="{{ $user->name }}" required>
            </div>
            <div class="mb-4">
                <label class="block text-gray-400 text-sm font-bold mb-2">Email</label>
                <input type="email" name="email" class="input-field" value="{{ $user->email }}" required>
            </div>
            <div class="mb-4">
                <label class="block text-gray-400 text-sm font-bold mb-2">Role</label>
                <select name="role" class="input-field" required>
                    <option value="user" {{ $user->role == 'user' ? 'selected' : '' }}>User</option>
                    <option value="staff" {{ $user->role == 'staff' ? 'selected' : '' }}>Staff</option>
                    <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Admin</option>
                </select>
            </div>
            <div class="mb-4">
                <label class="flex items-center">
                    <input type="checkbox" name="is_active" value="1" class="form-checkbox bg-gray-800 border-gray-700 text-blue-600" {{ $user->is_active ? 'checked' : '' }}>
                    <span class="ml-2 text-gray-400">Active</span>
                </label>
            </div>
            <div class="flex justify-end">
                <button type="submit" class="btn-primary">Update User</button>
            </div>
        </form>
    </div>
</x-app-layout>
