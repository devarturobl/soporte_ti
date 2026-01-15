<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Crear Ticket de Soporte
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto bg-white p-6 rounded shadow">

            {{-- Mensaje de éxito --}}
            @if(session('success'))
                <div class="bg-green-100 text-green-800 p-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Errores de validación --}}
            @if ($errors->any())
                <div class="bg-red-100 text-red-800 p-3 rounded mb-4">
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST"
                  action="{{ route('tickets.store') }}"
                  enctype="multipart/form-data">

                @csrf

                {{-- Tipo de problema --}}
                <div class="mb-4">
                    <label class="block font-medium mb-1">
                        Tipo de problema
                    </label>
                    <select name="problem_type_id"
                            class="w-full border rounded p-2">
                        @foreach($problemTypes as $type)
                            <option value="{{ $type->id }}">
                                {{ $type->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Prioridad --}}
                <div class="mb-4">
                    <label class="block font-medium mb-1">
                        Prioridad
                    </label>
                    <select name="priority"
                            class="w-full border rounded p-2">
                        <option value="baja">Baja</option>
                        <option value="media" selected>Media</option>
                        <option value="alta">Alta</option>
                    </select>
                </div>

                {{-- Descripción --}}
                <div class="mb-4">
                    <label class="block font-medium mb-1">
                        Descripción del problema
                    </label>
                    <textarea name="description"
                              rows="4"
                              class="w-full border rounded p-2"
                              placeholder="Describe el problema con el mayor detalle posible..."></textarea>
                </div>

                {{-- Adjuntar imágenes --}}
                <div class="mb-4">
                    <label class="block font-medium mb-1">
                        Adjuntar imágenes (opcional)
                    </label>
                    <input type="file"
                           name="images[]"
                           multiple
                           class="w-full border rounded p-2">
                </div>

                {{-- Botón --}}
                <div class="text-right">
                    <button type="submit"
                            class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                        Crear Ticket
                    </button>
                </div>

            </form>
        </div>
    </div>
</x-app-layout>
