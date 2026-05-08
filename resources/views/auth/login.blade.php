<x-guest-layout>
    <div class="mb-10">
        <h1 class="text-3xl font-extrabold text-gray-900">Iniciar Sesión</h1>
        <p class="text-gray-400 mt-2">Gestiona tu conocimiento y saldo virtual.</p>
    </div>

    <form method="POST" action="{{ route('login') }}" class="space-y-6">
        @csrf
        <div>
            <label class="block text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-2 ml-1">Correo Institucional</label>
            <input id="email" type="email" name="email" :value="old('email')" required autofocus 
                class="w-full bg-gray-50 border-gray-100 rounded-2xl py-4 px-6 text-gray-700 focus:border-[#ff6b00] focus:ring-0 transition-all placeholder:text-gray-300"
                placeholder="nombre@unab.edu.co">
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <div class="flex justify-between items-center mb-2 ml-1">
                <label class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em]">Contraseña</label>
                <a href="{{ route('password.request') }}" class="text-[10px] text-[#ff6b00] font-bold hover:underline">¿La olvidaste?</a>
            </div>
            <input id="password" type="password" name="password" required 
                class="w-full bg-gray-50 border-gray-100 rounded-2xl py-4 px-6 text-gray-700 focus:border-[#ff6b00] focus:ring-0 transition-all placeholder:text-gray-300"
                placeholder="••••••••">
        </div>

        <div class="flex items-center ml-1">
            <input id="remember_me" type="checkbox" name="remember" class="rounded border-gray-200 text-[#ff6b00] focus:ring-0">
            <span class="ml-2 text-sm text-gray-400">Recordarme en este equipo</span>
        </div>

        <button type="submit" class="w-full bg-[#ff6b00] hover:bg-orange-600 text-white font-black py-4 rounded-2xl shadow-xl shadow-orange-200 transition-all transform hover:-translate-y-1 active:scale-95 uppercase text-xs tracking-widest">
            Entrar a la plataforma
        </button>

        <p class="text-center text-sm text-gray-400 mt-8">
            ¿Nuevo aquí? <a href="{{ route('register') }}" class="text-[#ff6b00] font-bold hover:underline">Crea una cuenta</a>
        </p>
    </form>
</x-guest-layout>