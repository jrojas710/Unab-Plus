<x-app-layout>
    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Encabezado Centrado -->
            <div class="text-center mb-16">
                <h1 class="text-5xl font-extrabold text-gray-900 tracking-tight">
                    Bienvenido, <span class="text-[#ff6b00]">{{ Auth::user()->name }}</span>
                </h1>
                <p class="mt-4 text-xl text-gray-500">¿Qué quieres aprender hoy en UNAB Plus?</p>
            </div>

            <!-- Contenedor de Botones con tamaño fijo -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-4xl mx-auto">
                
                <!-- Botón Marketplace -->
                <a href="{{ route('courses.index') }}" class="group relative flex flex-col items-center justify-center p-10 bg-[#ff6b00] rounded-3xl shadow-2xl transition-all hover:scale-105 hover:bg-orange-600 h-64">
                    <svg class="w-16 h-16 text-white mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                    </svg>
                    <span class="text-2xl font-bold text-white uppercase tracking-wider">Explorar Marketplace</span>
                </a>

                <!-- Botón Mis Cursos -->
                <a href="{{ route('courses.my_courses') }}" class="group relative flex flex-col items-center justify-center p-10 bg-white border-2 border-gray-100 rounded-3xl shadow-xl transition-all hover:scale-105 hover:border-orange-200 h-64">
                    <svg class="w-16 h-16 text-[#ff6b00] mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                    </svg>
                    <span class="text-2xl font-bold text-gray-800 uppercase tracking-wider">Mis Cursos Inscritos</span>
                </a>

            </div>
        </div>
    </div>
</x-app-layout>