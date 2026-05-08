<x-guest-layout>
    <div class="mb-10">
        <h1 class="text-3xl font-extrabold text-gray-900">Crear Cuenta</h1>
        <p class="text-gray-400 mt-2">Únete a la red de expertos UNAB.</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf
        <div>
            <label class="block text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-1 ml-1">Nombre</label>
            <input id="name" type="text" name="name" required class="w-full bg-gray-50 border-gray-100 rounded-2xl py-3 px-5 text-gray-700 focus:border-[#ff6b00] focus:ring-0" placeholder="Tu nombre">
        </div>

        <div>
            <label class="block text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-1 ml-1">Correo</label>
            <input id="email" type="email" name="email" required class="w-full bg-gray-50 border-gray-100 rounded-2xl py-3 px-5 text-gray-700 focus:border-[#ff6b00] focus:ring-0" placeholder="email@unab.edu.co">
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-1 ml-1">Clave</label>
                <input id="password" type="password" name="password" required class="w-full bg-gray-50 border-gray-100 rounded-2xl py-3 px-5 text-gray-700 focus:border-[#ff6b00] focus:ring-0" placeholder="••••">
            </div>
            <div>
                <label class="block text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-1 ml-1">Confirmar</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required class="w-full bg-gray-50 border-gray-100 rounded-2xl py-3 px-5 text-gray-700 focus:border-[#ff6b00] focus:ring-0" placeholder="••••">
            </div>
        </div>

        <button type="submit" class="w-full bg-gray-900 hover:bg-black text-white font-black py-4 rounded-2xl mt-6 transition-all transform hover:-translate-y-1 shadow-xl uppercase text-xs tracking-widest">
            Registrarme ahora
        </button>

        <p class="text-center text-sm text-gray-400 mt-6">
            ¿Ya tienes cuenta? <a href="{{ route('login') }}" class="text-[#ff6b00] font-bold hover:underline">Inicia sesión</a>
        </p>
    </form>
</x-guest-layout>