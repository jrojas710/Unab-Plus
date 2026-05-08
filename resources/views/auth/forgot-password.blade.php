<x-guest-layout>
    <div class="mb-6 text-center">
        <div class="w-16 h-16 bg-orange-100 text-[#ff6b00] rounded-2xl flex items-center justify-center mx-auto mb-4">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
        </div>
        <h2 class="text-xl font-bold text-gray-800">Recuperar acceso</h2>
        <p class="text-sm text-gray-600 mt-2">
            No te preocupes. Dinos tu correo y te enviaremos un link para resetear tu clave.
        </p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-text-input id="email" class="block mt-1 w-full rounded-2xl border-gray-100 bg-gray-50" type="email" name="email" :value="old('email')" required autofocus placeholder="Tu correo de registro" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-6">
            <x-primary-button class="w-full justify-center py-4 bg-[#ff6b00] hover:bg-orange-600 font-bold rounded-2xl">
                {{ __('Enviar link de recuperación') }}
            </x-primary-button>
        </div>

        <div class="text-center mt-6">
            <a href="{{ route('login') }}" class="text-sm text-gray-400 hover:text-gray-600">Volver al login</a>
        </div>
    </form>
</x-guest-layout>