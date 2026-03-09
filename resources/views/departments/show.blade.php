<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-100 leading-tight">
                {{ __('Departamento') }}: {{ $department->name }}
            </h2>
            <a href="{{ route('departments.index') }}"
                class="inline-flex items-center text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-200 transition-colors">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Volver a Departamentos
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Status Legend --}}
            <div
                class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg transition-colors duration-200">
                <div class="p-4 sm:p-6">
                    <h4 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-3">Leyenda — Lo mínimo
                        necesario para laborar</h4>
                    <div class="flex flex-wrap gap-4 text-xs">
                        <div class="flex items-center gap-2">
                            <span
                                class="inline-flex items-center px-2 py-0.5 rounded-full font-medium bg-emerald-100 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-400">Completo</span>
                            <span class="text-gray-500 dark:text-gray-400">Tiene laptop o
                                CPU+Monitor+Teclado+Mouse</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span
                                class="inline-flex items-center px-2 py-0.5 rounded-full font-medium bg-amber-100 text-amber-700 dark:bg-amber-900/30 dark:text-amber-400">Incompleto</span>
                            <span class="text-gray-500 dark:text-gray-400">Faltan periféricos obligatorios</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span
                                class="inline-flex items-center px-2 py-0.5 rounded-full font-medium bg-gray-100 text-gray-500 dark:bg-gray-700 dark:text-gray-400">Sin
                                equipo</span>
                            <span class="text-gray-500 dark:text-gray-400">No tiene equipos asignados</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Main Table --}}
            <div
                class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg transition-colors duration-200">
                <div class="p-6 text-gray-900 dark:text-gray-100">

                    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 gap-4">
                        <div>
                            <h3 class="text-lg font-medium">Empleados y Equipos Asignados</h3>
                            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                                {{ $department->employees->count() }} empleado(s) en este departamento
                            </p>
                        </div>
                        {{-- Server-side export buttons --}}
                        <div class="flex items-center gap-2">
                            <a href="{{ route('departments.export.csv', $department) }}"
                                class="inline-flex items-center px-3 py-2 bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 rounded-md hover:bg-emerald-500/20 transition-colors text-xs font-semibold">
                                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                                CSV
                            </a>
                            <a href="{{ route('departments.export.xlsx', $department) }}"
                                class="inline-flex items-center px-3 py-2 bg-brand-primary/10 text-brand-primary dark:text-brand-accent rounded-md hover:bg-brand-primary/20 transition-colors text-xs font-semibold">
                                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                                XLSX
                            </a>
                            <a href="{{ route('departments.export.pdf', $department) }}"
                                class="inline-flex items-center px-3 py-2 bg-red-500/10 text-red-500 rounded-md hover:bg-red-500/20 transition-colors text-xs font-semibold">
                                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                                PDF
                            </a>
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table id="department-detail-table"
                            class="data-table min-w-full divide-y divide-gray-200 dark:divide-gray-700 w-full text-sm text-left">
                            <thead class="bg-brand-gray dark:bg-gray-700 text-brand-dark dark:text-gray-300">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">
                                        Empleado</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">
                                        Estatus</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">
                                        Equipos Asignados</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                                @foreach ($department->employees as $employee)
                                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors align-top">
                                        <td class="px-6 py-4 whitespace-nowrap dark:text-gray-300 font-medium">
                                            {{ $employee->name }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            @if ($employee->equip_status === 'completo')
                                                <span
                                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-100 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-400">
                                                    <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd"
                                                            d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                                            clip-rule="evenodd" />
                                                    </svg>
                                                    Completo
                                                </span>
                                            @elseif ($employee->equip_status === 'incompleto')
                                                <div>
                                                    <span
                                                        class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-amber-100 text-amber-700 dark:bg-amber-900/30 dark:text-amber-400">
                                                        <svg class="w-3 h-3 mr-1" fill="currentColor"
                                                            viewBox="0 0 20 20">
                                                            <path fill-rule="evenodd"
                                                                d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z"
                                                                clip-rule="evenodd" />
                                                        </svg>
                                                        Incompleto
                                                    </span>
                                                    <div class="mt-1.5 space-y-0.5">
                                                        @foreach ($employee->equip_missing as $item)
                                                            <span
                                                                class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-red-50 text-red-600 dark:bg-red-900/20 dark:text-red-400">
                                                                Falta: {{ $item }}
                                                            </span>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            @else
                                                <span
                                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-500 dark:bg-gray-700 dark:text-gray-400">
                                                    Sin equipo
                                                </span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 dark:text-gray-300">
                                            @if ($employee->equipment->count() > 0)
                                                <div class="space-y-3">
                                                    @foreach ($employee->equipment as $equip)
                                                        <div
                                                            class="flex flex-wrap items-start gap-2 {{ !$loop->last ? 'pb-3 border-b border-gray-100 dark:border-gray-700' : '' }}">
                                                            <span
                                                                class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-brand-primary/10 text-brand-primary dark:bg-brand-accent/20 dark:text-brand-accent">
                                                                {{ $equip->category->name }}
                                                            </span>
                                                            <span class="text-sm">
                                                                <strong>{{ $equip->brand }}</strong>
                                                                {{ $equip->model }}
                                                            </span>
                                                            <span class="text-xs text-gray-500 dark:text-gray-400">
                                                                S/N: {{ $equip->serial_number }}
                                                            </span>
                                                            @if ($equip->specs)
                                                                <span
                                                                    class="text-xs text-gray-400 dark:text-gray-500 italic">
                                                                    — {{ $equip->specs }}
                                                                </span>
                                                            @endif
                                                        </div>
                                                    @endforeach
                                                </div>
                                            @else
                                                <span class="text-gray-400 italic text-sm">Sin equipos asignados</span>
                                            @endif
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
