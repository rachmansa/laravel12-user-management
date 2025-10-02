<div>
    <div class="relative mb-6 w-full">
        <flux:heading size="xl" level="1">{{ __('Edit User') }}</flux:heading>
        <flux:subheading size="lg" class="mb-6">{{ __('Update user information') }}</flux:subheading>
        <flux:separator variant="subtle" />
    </div>

    <div class="p-3">
        <a href="{{ route('users.index') }}"
            class="mb-4 inline-block px-4 py-2 text-sm font-medium text-white bg-gray-700 rounded-lg hover:bg-gray-800 focus:ring-4 focus:outline-none focus:ring-blue-300">
            {{ __('Back') }}
        </a>

        {{-- Success Message --}}
        @if (session()->has('message'))
            <div class="mb-4 p-4 text-sm text-green-800 rounded-lg bg-green-50 border border-green-300" role="alert">
                {{ session('message') }}
            </div>
        @endif

        {{-- Error Message --}}
        @if ($errors->any())
            <div class="mb-4 p-4 text-sm text-red-800 rounded-lg bg-red-50 border border-red-300" role="alert">
                <ul class="list-disc pl-5 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="mt-4">
            <form wire:submit="submit" class="mt-6 space-y-6">
                @csrf

                {{-- Name --}}
                <flux:input wire:model="name" label="Username" name="name" placeholder="John Doe" required />
                @error('name')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror

                {{-- Email --}}
                <flux:input wire:model="email" label="Email" type="email" name="email"
                    placeholder="example@email.com" required />
                @error('email')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror

                {{-- Role --}}
                <div>
                    <label for="role" class="block text-sm font-medium text-gray-700 mb-2">
                        {{ __('Assign Role') }}
                    </label>
                    <div class="relative">
                        <select id="role" wire:model="selectedRole"
                            class="block w-full rounded-lg border border-gray-300 bg-white py-2 px-3 pr-10 text-sm shadow-sm ">
                            <option value="">{{ __('-- Select Role --') }}</option>
                            @foreach ($roles as $role)
                                <option value="{{ $role }}">{{ ucfirst($role) }}</option>
                            @endforeach
                        </select>
                        <span class="absolute inset-y-0 right-2 flex items-center pointer-events-none text-gray-400">
                            ▾
                        </span>
                    </div>
                    @error('selectedRole')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>


                {{-- Password --}}
                <flux:input wire:model="password" label="Password" type="password" name="password"
                    placeholder="********" />
                @error('password')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror

                {{-- Confirm Password --}}
                <flux:input wire:model="password_confirmation" label="Confirm Password" type="password"
                    name="password_confirmation" placeholder="********" />

                <div class="flex justify-between">
                    <button type="submit"
                        class="px-5 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 focus:ring-4 focus:outline-none focus:ring-blue-300">
                        {{ __('Update User') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
