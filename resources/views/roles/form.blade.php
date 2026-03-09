<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-100 leading-tight">
            {{ isset($role) ? __('Edit Role') : __('Add Role') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div
                class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg transition-colors duration-200">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <form action="{{ isset($role) ? route('roles.update', $role) : route('roles.store') }}"
                        method="POST">
                        @csrf
                        @if (isset($role))
                            @method('PUT')
                        @endif

                        <div class="mb-6">
                            <x-input-label for="name" value="Role Name:" />
                            <x-text-input id="name" class="block mt-1 w-full max-w-md" type="text"
                                name="name" :value="old('name', $role->name ?? '')" required
                                {{ isset($role) && $role->name === 'Admin' ? 'readonly' : '' }} />
                            <x-input-error :messages="$errors->get('name')" class="mt-2" />
                        </div>

                        <div class="mb-6">
                            <x-input-label value="Permissions:" />
                            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3 mt-2">
                                @foreach ($permissions as $permission)
                                    <div
                                        class="flex items-center p-3 rounded-lg border border-gray-200 dark:border-gray-600 hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                                        <input type="checkbox" name="permissions[]" value="{{ $permission->name }}"
                                            id="perm_{{ $permission->id }}"
                                            class="rounded border-gray-300 dark:border-gray-700 dark:bg-gray-900 focus:ring-brand-primary dark:focus:ring-brand-primary text-brand-primary"
                                            {{ in_array($permission->name, old('permissions', isset($rolePermissions) ? $rolePermissions : [])) ? 'checked' : '' }}
                                            {{ isset($role) && $role->name === 'Admin' ? 'disabled' : '' }}>
                                        <label for="perm_{{ $permission->id }}"
                                            class="ml-2 text-gray-700 dark:text-gray-300 text-sm cursor-pointer">{{ $permission->name }}</label>
                                    </div>
                                @endforeach
                            </div>
                            <x-input-error :messages="$errors->get('permissions')" class="mt-2" />
                        </div>

                        <div class="flex items-center justify-end mt-6 gap-4">
                            <a href="{{ route('roles.index') }}"
                                class="text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-200 transition-colors">
                                Cancel
                            </a>
                            <x-primary-button {{ isset($role) && $role->name === 'Admin' ? 'disabled' : '' }}>
                                {{ isset($role) ? 'Actualizar Rol' : 'Guardar Registro' }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
