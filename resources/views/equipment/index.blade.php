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
                        <h3 class="text-lg font-medium">{{ __('All Equipment') }}</h3>
                        <a href="{{ route('equipment.create') }}"
                            class="inline-flex items-center px-4 py-2 bg-brand-primary text-white rounded-md hover:bg-brand-accent transition-colors text-sm font-semibold shadow-sm">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 4v16m8-8H4" />
                            </svg>
                            {{ __('Registrar Equipo') }}
                        </a>
                    </div>

                    <div class="overflow-x-auto">
                        <table
                            class="data-table min-w-full divide-y divide-gray-200 dark:divide-gray-700 w-full text-sm text-left">
                            <thead class="bg-brand-gray dark:bg-gray-700 text-brand-dark dark:text-gray-300">
                                <tr>
                                    <th class="px-3 py-3 text-left text-xs font-medium uppercase tracking-wider">
                                        {{ __('Category') }}</th>
                                    <th class="px-3 py-3 text-left text-xs font-medium uppercase tracking-wider">
                                        {{ __('Brand / Model / S/N') }}</th>
                                    <th class="px-3 py-3 text-left text-xs font-medium uppercase tracking-wider">
                                        {{ __('B/N') }}</th>
                                    <th class="px-3 py-3 text-left text-xs font-medium uppercase tracking-wider">
                                        {{ __('Specs (CPU/RAM/HDD)') }}</th>
                                    <th class="px-3 py-3 text-left text-xs font-medium uppercase tracking-wider">
                                        {{ __('Status') }}</th>
                                    <th class="px-3 py-3 text-left text-xs font-medium uppercase tracking-wider">
                                        {{ __('Assigned To') }}</th>
                                    <th class="px-3 py-3 text-right text-xs font-medium uppercase tracking-wider">
                                        {{ __('Actions') }}</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                                @foreach ($equipment as $item)
                                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                                        <td class="px-3 py-3 dark:text-gray-300 text-sm">
                                            {{ $item->category->name }}</td>
                                        <td class="px-3 py-3 dark:text-gray-300 text-sm">
                                            <span class="font-semibold">{{ $item->brand }}</span> <br>
                                            <span class="text-xs text-gray-500">{{ $item->model }}</span> <br>
                                            <span class="text-xs text-gray-400">S/N: {{ $item->serial_number ?: 'N/A' }}</span>
                                        </td>
                                        <td class="px-3 py-3 dark:text-gray-300 text-sm">
                                            <span class="font-bold text-brand-primary">{{ $item->full_bien_nacional }}</span>
                                        </td>
                                        <td class="px-3 py-3 dark:text-gray-300 text-xs">
                                            @if($item->processor || $item->ram || $item->hard_drive)
                                                {{ $item->processor ?: '-' }} <br>
                                                {{ $item->ram ?: '-' }} <br>
                                                {{ $item->hard_drive ?: '-' }}
                                            @else
                                                <span class="italic text-gray-500">{{ str($item->specs)->limit(40) ?: 'Sin especificaciones' }}</span>
                                            @endif
                                        </td>
                                        <td class="px-3 py-3 dark:text-gray-300">
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                                {{ $item->status === 'Asignado' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                                {{ $item->status }}
                                            </span>
                                        </td>
                                        <td class="px-3 py-3 dark:text-gray-300 text-sm">
                                            @if ($item->employee)
                                                <span class="font-medium">{{ $item->employee->name }}</span> <br>
                                                <span class="text-xs text-gray-600 dark:text-gray-400">C.I: {{ $item->employee->ci ?: 'No Posee' }}</span> <br>
                                                <span
                                                    class="text-xs text-gray-500 dark:text-gray-400">{{ $item->employee->department->name }}</span>
                                            @else
                                                <span class="text-gray-400 italic">{{ __('Unassigned') }}</span>
                                            @endif
                                        </td>
                                        <td class="px-3 py-3 text-sm font-medium text-right whitespace-nowrap">
                                            <a href="{{ route('equipment.edit', $item) }}"
                                                class="inline-flex items-center px-2 py-1 bg-brand-accent/10 text-brand-accent rounded hover:bg-brand-accent/20 transition-colors mr-1 text-xs font-semibold" title="Edit">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" /></svg>
                                            </a>
                                            <form action="{{ route('equipment.destroy', $item) }}" method="POST"
                                                class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="inline-flex items-center px-2 py-1 bg-red-500/10 text-red-500 rounded hover:bg-red-500/20 transition-colors text-xs font-semibold"
                                                    onclick="return confirm('Are you sure?')" title="Delete">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                                </button>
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
