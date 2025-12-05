<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ __('Create User') }}
        </h2>
    </x-slot>

    <div class="card max-w-2xl mx-auto">
        <form method="POST" action="{{ route('admin.users.store') }}">
            @csrf
            <div class="mb-4">
                <label class="block text-gray-400 text-sm font-bold mb-2">Name</label>
                <input type="text" name="name" class="input-field" required>
            </div>
            <div class="mb-4">
                <label class="block text-gray-400 text-sm font-bold mb-2">Email</label>
                <input type="email" name="email" class="input-field" required>
            </div>
            <div class="mb-4">
                <label class="block text-gray-400 text-sm font-bold mb-2">Password</label>
                <input type="password" name="password" class="input-field" required>
            </div>
            <div class="mb-4">
                <label class="block text-gray-400 text-sm font-bold mb-2">Confirm Password</label>
                <input type="password" name="password_confirmation" class="input-field" required>
            </div>
            <div class="mb-4">
                <label class="block text-gray-400 text-sm font-bold mb-2">Role</label>
                <select name="role" class="input-field" required>
                    <option value="user">User</option>
                    <option value="staff">Staff</option>
                    <option value="admin">Admin</option>
                </select>
            </div>
            <div class="flex justify-end">
                <button type="submit" class="btn-primary">Create User</button>
            </div>
        </form>
    </div>
</x-app-layout>
