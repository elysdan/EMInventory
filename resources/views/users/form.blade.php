<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-100 leading-tight">
            {{ isset($user) ? __('Edit User') : __('Add User') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div
                class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg transition-colors duration-200">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <form action="{{ isset($user) ? route('users.update', $user) : route('users.store') }}"
                        method="POST">
                        @csrf
                        @if (isset($user))
                            @method('PUT')
                        @endif

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <x-input-label for="name" value="Name:" />
                                <x-text-input id="name" class="block mt-1 w-full" type="text" name="name"
                                    :value="old('name', $user->name ?? '')" required />
                                <x-input-error :messages="$errors->get('name')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="email" value="Email:" />
                                <x-text-input id="email" class="block mt-1 w-full" type="email" name="email"
                                    :value="old('email', $user->email ?? '')" required />
                                <x-input-error :messages="$errors->get('email')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="password"
                                    value="Password: {{ isset($user) ? '(leave blank to keep current)' : '' }}" />
                                <x-text-input id="password" class="block mt-1 w-full" type="password" name="password"
                                    {{ isset($user) ? '' : 'required' }} />
                                <x-input-error :messages="$errors->get('password')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="password_confirmation" value="Confirm Password:" />
                                <x-text-input id="password_confirmation" class="block mt-1 w-full" type="password"
                                    name="password_confirmation" {{ isset($user) ? '' : 'required' }} />
                            </div>
                        </div>

                        <div class="mt-6">
                            <x-input-label value="Roles:" />
                            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3 mt-2">
                                @foreach ($roles as $role)
                                    <div
                                        class="flex items-center p-3 rounded-lg border border-gray-200 dark:border-gray-600 hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                                        <input type="checkbox" name="roles[]" value="{{ $role }}"
                                            id="role_{{ $role }}"
                                            class="rounded border-gray-300 dark:border-gray-700 dark:bg-gray-900 focus:ring-brand-primary dark:focus:ring-brand-primary text-brand-primary"
                                            {{ in_array($role, old('roles', isset($userRoles) ? $userRoles : [])) ? 'checked' : '' }}>
                                        <label for="role_{{ $role }}"
                                            class="ml-2 text-gray-700 dark:text-gray-300 text-sm cursor-pointer">{{ $role }}</label>
                                    </div>
                                @endforeach
                            </div>
                            <x-input-error :messages="$errors->get('roles')" class="mt-2" />
                        </div>

                        <div class="flex items-center justify-end mt-6 gap-4">
                            <a href="{{ route('users.index') }}"
                                class="text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-200 transition-colors">
                                Cancel
                            </a>
                            <x-primary-button>
                                {{ isset($user) ? 'Actualizar Usuario' : 'Guardar Registro' }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
