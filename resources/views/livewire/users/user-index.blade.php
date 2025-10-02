<div>
    <div class="relative mb-6 w-full">
        <h1 class="text-2xl font-bold text-gray-800">{{ __('Users') }}</h1>
        <p class="text-gray-600 mb-6">{{ __('Manage all users') }}</p>
        <hr class="border-gray-200" />
    </div>

    <div class="p-3">
        {{-- Success Message --}}
        @if (session()->has('message'))
            <div class="mb-4 p-4 text-sm text-green-800 rounded-lg bg-green-50 border border-green-300" role="alert">
                {{ session('message') }}
            </div>
        @endif

        {{-- Error Message (flash) --}}
        @if (session()->has('error'))
            <div class="mb-4 p-4 text-sm text-red-800 rounded-lg bg-red-50 border border-red-300" role="alert">
                {{ session('error') }}
            </div>
        @endif

        {{-- Validation Errors --}}
        @if ($errors->any())
            <div class="mb-4 p-4 text-sm text-red-800 rounded-lg bg-red-50 border border-red-300" role="alert">
                <ul class="list-disc pl-5 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Tombol Create hanya untuk Admin --}}
        @if (auth()->user()?->hasRole('admin'))
            <a href="{{ route('users.create') }}"
                class="mb-4 inline-block px-4 py-2 text-sm font-medium text-white bg-gray-700 rounded-lg hover:bg-gray-800 focus:ring-4 focus:outline-none focus:ring-blue-300">
                {{ __('Create User') }}
            </a>
        @endif

        {{-- Search --}}
        <div class="flex justify-end mb-4">
            <input type="text" wire:model.live="search"
                class="w-1/3 px-3 py-2 border rounded-lg focus:ring focus:ring-indigo-200"
                placeholder="Search users..." />
        </div>

        <div class="overflow-x-auto mt-4 bg-white shadow rounded-lg">
            <table class="w-full text-sm text-left text-gray-700 border-collapse">
                <thead class="text-xs uppercase bg-gray-100 text-gray-700">
                    <tr>
                        <th class="px-6 py-3">#</th>
                        <th class="px-6 py-3">Name</th>
                        <th class="px-6 py-3">Email</th>
                        <th class="px-6 py-3">Role</th>
                        <th class="px-6 py-3 w-48">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $index => $user)
                        <tr class="odd:bg-white even:bg-gray-50 border-b border-gray-200">
                            <td class="px-6 py-2">
                                {{ ($users->currentPage() - 1) * $users->perPage() + $loop->iteration }}
                            </td>
                            <td class="px-6 py-2">{{ $user->name }}</td>
                            <td class="px-6 py-2">{{ $user->email }}</td>
                            <td class="px-6 py-2">
                                <span class="px-2 py-1 text-xs font-medium bg-indigo-100 text-indigo-700 rounded">
                                    {{ ucfirst($user->role ?? 'user') }}
                                </span>
                            </td>
                            <td class="px-6 py-2 space-x-2">
                                @if (auth()->user()?->hasRole('admin'))
                                    <a href="{{ route('users.edit', $user) }}"
                                        class="inline-block px-3 py-2 text-xs font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 focus:ring-4 focus:outline-none focus:ring-blue-300">
                                        Edit
                                    </a>

                                    <button wire:click="confirmDelete({{ $user->id }})"
                                        class="inline-block px-3 py-2 text-xs font-medium text-white bg-red-600 rounded-lg hover:bg-red-700 focus:ring-4 focus:outline-none focus:ring-red-300">
                                        Delete
                                    </button>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-4 text-center text-gray-500">
                                No users found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            {{-- Pagination --}}
            <div class="mt-4 px-6 py-2">
                {{ $users->links() }}
            </div>

            @if ($confirmingUserDeletion)
                <div class="fixed inset-0 flex items-center justify-center z-50  bg-black/50">
                    <div class="bg-white rounded-lg shadow-lg p-6 w-96">
                        <h2 class="text-lg font-semibold text-gray-800">Confirm Deletion</h2>
                        <p class="mt-2 text-sm text-gray-600">Are you sure you want to delete this user?</p>

                        <div class="mt-4 flex justify-end space-x-2">
                            <button wire:click="$set('confirmingUserDeletion', false)"
                                class="px-4 py-2 bg-gray-300 rounded-lg hover:bg-gray-400">
                                Cancel
                            </button>

                            <button wire:click="deleteUser"
                                class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">
                                Delete
                            </button>
                        </div>
                    </div>
                </div>
            @endif

        </div>
    </div>
</div>
