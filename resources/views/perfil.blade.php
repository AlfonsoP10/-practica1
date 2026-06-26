<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Mi Perfil') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 space-y-4">

                    <div class="border-b pb-4">
                        <h3 class="text-2xl font-bold mb-2">
                            ¡Bienvenido, {{ $user->name }}!
                        </h3>
                        <p class="text-gray-600">
                            Esta es tu página de perfil personal.
                        </p>
                    </div>

                    <div class="space-y-3">
                        <div class="flex items-center">
                            <span class="font-semibold w-32">Nombre:</span>
                            <span>{{ $user->name }}</span>
                        </div>

                        <div class="flex items-center">
                            <span class="font-semibold w-32">Correo:</span>
                            <span>{{ $user->email }}</span>
                        </div>

                        <div class="flex items-center">
                            <span class="font-semibold w-32">Teléfono:</span>
                            <span>
                                <a href="tel:{{ $user->telefono }}" class="text-blue-600 hover:underline">
                                    {{ $user->telefono }}
                                </a>
                            </span>
                        </div>

                        <div class="flex items-center">
                            <span class="font-semibold w-32">Registrado:</span>
                            <span>{{ $user->created_at->format('d/m/Y H:i') }}</span>
                        </div>

                        <div class="flex items-center">
                            <span class="font-semibold w-32">ID Usuario:</span>
                            <span>#{{ $user->id }}</span>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>