<x-app-layout>
    <x-slot name="header">Resumen de Actividad</x-slot>

    <div class="max-w-6xl mx-auto">
        <!-- BANNER DE BIENVENIDA -->
        <div class="relative bg-[#0f1115] rounded-[3rem] p-12 overflow-hidden mb-10 shadow-2xl animate__animated animate__fadeIn">
            <!-- Decoración de fondo sutil -->
            <div class="absolute top-0 right-0 w-64 h-64 bg-[#ff6b00] rounded-full filter blur-[100px] opacity-20"></div>
            
            <div class="relative z-10">
                <span class="text-[#ff6b00] font-black text-[10px] uppercase tracking-[0.4em] mb-4 block">Portal Institucional</span>
                <h1 class="text-5xl font-black text-white leading-tight">
                    Hola, <span class="text-transparent bg-clip-text bg-gradient-to-r from-[#ff6b00] to-orange-400">{{ explode(' ', Auth::user()->name)[0] }}</span>.
                </h1>
                <p class="text-white/40 mt-4 text-lg max-w-xl font-light">
                    Hoy es un excelente día para continuar con tus micro-certificaciones. Tienes acceso ilimitado a todo el catálogo UNAB.
                </p>
            </div>
        </div>

        <!-- ACCIONES RÁPIDAS -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <a href="{{ route('courses.index') }}" class="group bg-white p-10 rounded-[3rem] border border-gray-100 shadow-sm transition-all duration-500 hover:shadow-2xl hover:-translate-y-2">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-2xl font-black text-gray-900">Explorar Marketplace</h3>
                        <p class="text-gray-400 mt-2 text-sm italic">Encuentra nuevos conocimientos.</p>
                    </div>
                    <div class="w-16 h-16 bg-orange-50 rounded-2xl flex items-center justify-center text-[#ff6b00] group-hover:bg-[#ff6b00] group-hover:text-white transition-all duration-500">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                    </div>
                </div>
            </a>

            <a href="{{ route('courses.my_courses') }}" class="group bg-white p-10 rounded-[3rem] border border-gray-100 shadow-sm transition-all duration-500 hover:shadow-2xl hover:-translate-y-2">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-2xl font-black text-gray-900">Mis Estudios</h3>
                        <p class="text-gray-400 mt-2 text-sm italic">Continúa donde lo dejaste.</p>
                    </div>
                    <div class="w-16 h-16 bg-gray-50 rounded-2xl flex items-center justify-center text-gray-400 group-hover:bg-gray-900 group-hover:text-white transition-all duration-500">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13"></path></svg>
                    </div>
                </div>
            </a>
        </div>
    </div>
</x-app-layout>