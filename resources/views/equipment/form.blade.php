<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-100 leading-tight">
            {{ isset($equipment) ? __('Edit Equipment') : __('Add Equipment') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div
                class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg transition-colors duration-200">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <form
                        action="{{ isset($equipment) ? route('equipment.update', $equipment) : route('equipment.store') }}"
                        method="POST">
                        @csrf
                        @if (isset($equipment))
                            @method('PUT')
                        @endif

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <x-input-label for="category_id" value="Category" />
                                <select id="category_id" name="category_id"
                                    class="border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-brand-primary dark:focus:border-brand-primary focus:ring-brand-primary dark:focus:ring-brand-primary rounded-md shadow-sm block mt-1 w-full"
                                    required>
                                    <option value="">Select Category</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}"
                                            {{ old('category_id', $equipment->category_id ?? '') == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <x-input-error :messages="$errors->get('category_id')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="employee_id" value="Assigned To (Employee)" />
                                <select id="employee_id" name="employee_id"
                                    class="border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-brand-primary dark:focus:border-brand-primary focus:ring-brand-primary dark:focus:ring-brand-primary rounded-md shadow-sm block mt-1 w-full">
                                    <option value="">Unassigned</option>
                                    @foreach ($employees as $employee)
                                        <option value="{{ $employee->id }}"
                                            {{ old('employee_id', $equipment->employee_id ?? '') == $employee->id ? 'selected' : '' }}>
                                            {{ $employee->name }} ({{ $employee->department->name }})
                                        </option>
                                    @endforeach
                                </select>
                                <x-input-error :messages="$errors->get('employee_id')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="brand" value="Brand" />
                                <x-text-input id="brand" class="block mt-1 w-full" type="text" name="brand"
                                    :value="old('brand', $equipment->brand ?? '')" />
                                <x-input-error :messages="$errors->get('brand')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="bien_nacional" value="Bien Nacional (B/N)" />
                                <x-text-input id="bien_nacional" class="block mt-1 w-full" type="text" name="bien_nacional"
                                    :value="old('bien_nacional', $equipment->bien_nacional ?? '')" placeholder="Ej. 000005 o No posee" />
                                <x-input-error :messages="$errors->get('bien_nacional')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="department_id" value="Ubicación / Resguardo (Si no está asignado)" />
                                <select id="department_id" name="department_id"
                                    class="border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-brand-primary dark:focus:border-brand-primary focus:ring-brand-primary dark:focus:ring-brand-primary rounded-md shadow-sm block mt-1 w-full">
                                    <option value="">Seleccione Departamento</option>
                                    @foreach ($departments as $department)
                                        <option value="{{ $department->id }}"
                                            {{ old('department_id', $equipment->department_id ?? '') == $department->id ? 'selected' : '' }}>
                                            {{ $department->name }} ({{ $department->code ?? 'Sin código' }})
                                        </option>
                                    @endforeach
                                </select>
                                <x-input-error :messages="$errors->get('department_id')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="status" value="Estado del Equipo" />
                                <select id="status" name="status"
                                    class="border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-brand-primary dark:focus:border-brand-primary focus:ring-brand-primary dark:focus:ring-brand-primary rounded-md shadow-sm block mt-1 w-full"
                                    required>
                                    <option value="Inventario" {{ old('status', $equipment->status ?? 'Inventario') == 'Inventario' ? 'selected' : '' }}>Inventario</option>
                                    <option value="Asignado" {{ old('status', $equipment->status ?? '') == 'Asignado' ? 'selected' : '' }}>Asignado</option>
                                    <option value="Dañado" {{ old('status', $equipment->status ?? '') == 'Dañado' ? 'selected' : '' }}>Dañado</option>
                                    <option value="Reparado" {{ old('status', $equipment->status ?? '') == 'Reparado' ? 'selected' : '' }}>Reparado</option>
                                </select>
                                <x-input-error :messages="$errors->get('status')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="model" value="Model" />
                                <x-text-input id="model" class="block mt-1 w-full" type="text" name="model"
                                    :value="old('model', $equipment->model ?? '')" />
                                <x-input-error :messages="$errors->get('model')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="serial_number" value="Serial Number" />
                                <x-text-input id="serial_number" class="block mt-1 w-full" type="text"
                                    name="serial_number" :value="old('serial_number', $equipment->serial_number ?? '')" />
                                <x-input-error :messages="$errors->get('serial_number')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="processor" value="Procesador" />
                                <x-text-input id="processor" class="block mt-1 w-full" type="text" name="processor"
                                    :value="old('processor', $equipment->processor ?? '')" />
                                <x-input-error :messages="$errors->get('processor')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="ram" value="Memoria RAM" />
                                <x-text-input id="ram" class="block mt-1 w-full" type="text" name="ram"
                                    :value="old('ram', $equipment->ram ?? '')" />
                                <x-input-error :messages="$errors->get('ram')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="hard_drive" value="Disco Duro" />
                                <x-text-input id="hard_drive" class="block mt-1 w-full" type="text" name="hard_drive"
                                    :value="old('hard_drive', $equipment->hard_drive ?? '')" />
                                <x-input-error :messages="$errors->get('hard_drive')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="mac_address" value="Dirección MAC" />
                                <x-text-input id="mac_address" class="block mt-1 w-full" type="text" name="mac_address"
                                    :value="old('mac_address', $equipment->mac_address ?? '')" />
                                <x-input-error :messages="$errors->get('mac_address')" class="mt-2" />
                            </div>

                            <div class="col-span-1 md:col-span-2">
                                <x-input-label for="specs" value="Specifications" />
                                <textarea id="specs" name="specs"
                                    class="border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-brand-primary dark:focus:border-brand-primary focus:ring-brand-primary dark:focus:ring-brand-primary rounded-md shadow-sm block mt-1 w-full"
                                    rows="3">{{ old('specs', $equipment->specs ?? '') }}</textarea>
                                <x-input-error :messages="$errors->get('specs')" class="mt-2" />
                            </div>
                        </div>

                        <div class="flex items-center justify-end mt-6 gap-4">
                            <a href="{{ route('equipment.index') }}"
                                class="text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-200 transition-colors">Cancel</a>
                            <x-primary-button>
                                {{ isset($equipment) ? __('Actualizar Equipo') : __('Guardar Registro') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
