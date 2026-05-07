<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-black text-3xl text-gray-900 leading-tight">
                {{ __('Mi Perfil') }}
            </h2>

            <span class="bg-orange-100 text-[#ff6b00] px-4 py-2 rounded-full text-sm font-bold">
                {{ ucfirst(Auth::user()->role ?? 'usuario') }}
            </span>
        </div>
    </x-slot>

    <div class="py-12 bg-gray-50">

        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">

            <!-- Tarjeta Perfil -->
            <div class="bg-white shadow-sm rounded-3xl border border-gray-100 overflow-hidden">

                <div class="bg-gradient-to-r from-[#ff6b00] to-orange-500 p-8 text-white">

                    <div class="flex items-center gap-5">

                        <div class="w-20 h-20 rounded-full bg-white/20 flex items-center justify-center text-3xl font-black backdrop-blur">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </div>

                        <div>
                            <h2 class="text-3xl font-black">
                                {{ Auth::user()->name }}
                            </h2>

                            <p class="text-orange-100">
                                {{ Auth::user()->email }}
                            </p>
                        </div>

                    </div>

                </div>

                <div class="p-8">

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                        <!-- Información -->
                        <div class="bg-gray-50 rounded-2xl p-5 border border-gray-100">
                            <p class="text-xs uppercase text-gray-400 font-bold mb-2">
                                Rol Actual
                            </p>

                            <h3 class="text-xl font-black text-[#ff6b00]">
                                {{ ucfirst(Auth::user()->role ?? 'Usuario') }}
                            </h3>
                        </div>

                        <div class="bg-gray-50 rounded-2xl p-5 border border-gray-100">
                            <p class="text-xs uppercase text-gray-400 font-bold mb-2">
                                Estado
                            </p>

                            <h3 class="text-xl font-black text-green-600">
                                Cuenta Activa
                            </h3>
                        </div>

                        <div class="bg-gray-50 rounded-2xl p-5 border border-gray-100">
                            <p class="text-xs uppercase text-gray-400 font-bold mb-2">
                                Miembro desde
                            </p>

                            <h3 class="text-xl font-black text-gray-800">
                                {{ Auth::user()->created_at->format('Y') }}
                            </h3>
                        </div>

                    </div>

                </div>

            </div>

            <!-- Ajustes de desarrollador -->
            <div class="p-6 sm:p-8 bg-white shadow-sm rounded-3xl border-2 border-orange-100">

                <h3 class="text-xl font-black text-gray-900 mb-6 uppercase text-[#ff6b00]">
                    Demo / Ajustes de Desarrollador
                </h3>

                <div class="flex flex-wrap gap-4">

                    <!-- Recargar -->
                    <form action="{{ route('wallet.recharge') }}" method="POST">
                        @csrf

                        <button
                            type="submit"
                            class="bg-green-600 hover:bg-green-700 text-white px-5 py-3 rounded-2xl text-sm font-bold transition shadow-lg shadow-green-100">
                            + Recargar $50.000
                        </button>
                    </form>

                    <!-- Cambiar rol -->
                    <form action="{{ route('profile.toggle_role') }}" method="POST">
                        @csrf

                        <button
                            type="submit"
                            class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-2xl text-sm font-bold transition shadow-lg shadow-blue-100">
                            Cambiar a
                            {{ Auth::user()->role == 'professor' ? 'Estudiante' : 'Profesor' }}
                        </button>
                    </form>

                </div>

                <p class="text-xs text-gray-500 mt-5 italic">
                    * Solo disponible para fines de demostración del proyecto.
                </p>

            </div>

            <!-- Actualizar información -->
            <div class="p-6 sm:p-8 bg-white shadow-sm rounded-3xl border border-gray-100">
                <div class="max-w-2xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <!-- Actualizar contraseña -->
            <div class="p-6 sm:p-8 bg-white shadow-sm rounded-3xl border border-gray-100">
                <div class="max-w-2xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <!-- Eliminar cuenta -->
            <div class="p-6 sm:p-8 bg-white shadow-sm rounded-3xl border border-red-100">
                <div class="max-w-2xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>

        </div>

    </div>
</x-app-layout>