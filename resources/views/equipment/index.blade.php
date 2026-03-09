<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-100 leading-tight">
            {{ __('Equipment') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div
                class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg transition-colors duration-200">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 gap-4">
                        <h3 class="text-lg font-medium">All Equipment</h3>
                        <a href="{{ route('equipment.create') }}"
                            class="inline-flex items-center px-4 py-2 bg-brand-primary text-white rounded-md hover:bg-brand-accent transition-colors text-sm font-semibold shadow-sm">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 4v16m8-8H4" />
                            </svg>
                            Registrar Equipo
                        </a>
                    </div>

                    <div class="overflow-x-auto">
                        <table
                            class="data-table min-w-full divide-y divide-gray-200 dark:divide-gray-700 w-full text-sm text-left">
                            <thead class="bg-brand-gray dark:bg-gray-700 text-brand-dark dark:text-gray-300">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">
                                        Category</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">
                                        Brand / Model</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">
                                        Serial Number</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">
                                        Specs</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">
                                        Assigned To</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">
                                        Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                                @foreach ($equipment as $item)
                                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                                        <td class="px-6 py-4 whitespace-nowrap dark:text-gray-300">
                                            {{ $item->category->name }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap dark:text-gray-300">{{ $item->brand }} -
                                            {{ $item->model }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap dark:text-gray-300">
                                            {{ $item->serial_number }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap dark:text-gray-300">
                                            {{ str($item->specs)->limit(30) }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap dark:text-gray-300">
                                            @if ($item->employee)
                                                {{ $item->employee->name }} <br>
                                                <span
                                                    class="text-xs text-gray-500 dark:text-gray-400">{{ $item->employee->department->name }}</span>
                                            @else
                                                <span class="text-gray-400 italic">Unassigned</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <a href="{{ route('equipment.edit', $item) }}"
                                                class="inline-flex items-center px-3 py-1.5 bg-brand-accent/10 text-brand-accent rounded-md hover:bg-brand-accent/20 transition-colors mr-2 text-xs font-semibold">Edit</a>
                                            <form action="{{ route('equipment.destroy', $item) }}" method="POST"
                                                class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="inline-flex items-center px-3 py-1.5 bg-red-500/10 text-red-500 rounded-md hover:bg-red-500/20 transition-colors text-xs font-semibold"
                                                    onclick="return confirm('Are you sure?')">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
