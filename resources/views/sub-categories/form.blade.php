<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-100 leading-tight">
            {{ isset($subCategory) ? __('Editar Sub-categoría') : __('Agregar Sub-categoría') }}
            — {{ $category->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div
                class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg transition-colors duration-200">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <form method="POST"
                        action="{{ isset($subCategory)
                            ? route('categories.sub-categories.update', [$category, $subCategory])
                            : route('categories.sub-categories.store', $category) }}">
                        @csrf
                        @if (isset($subCategory))
                            @method('PUT')
                        @endif

                        <div class="mb-6">
                            <label for="name"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Nombre de la Sub-categoría
                            </label>
                            <input type="text" name="name" id="name"
                                value="{{ old('name', $subCategory->name ?? '') }}"
                                class="w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 shadow-sm focus:border-brand-primary focus:ring-brand-primary"
                                required autofocus>
                            @error('name')
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex items-center gap-4">
                            <button type="submit"
                                class="inline-flex items-center px-4 py-2 bg-brand-primary text-white rounded-md hover:bg-brand-accent transition-colors text-sm font-semibold shadow-sm">
                                {{ isset($subCategory) ? 'Actualizar' : 'Guardar' }}
                            </button>
                            <a href="{{ route('categories.show', $category) }}"
                                class="text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-200 transition-colors">
                                Cancelar
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
