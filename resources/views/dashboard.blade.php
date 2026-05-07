<x-app-layout>
    <div class="py-16 bg-[#fcfcfc] min-h-screen flex items-center">
        <div class="max-w-4xl mx-auto px-6 w-full">
            
            <!-- 1. Encabezado Estructurado -->
            <div class="text-center mb-12 animate__animated animate__fadeIn">
                <p class="text-[#ff6b00] font-bold tracking-[0.2em] uppercase text-[10px] mb-2">Sistema de Gestión de Expertos</p>
                <h1 class="text-4xl font-light text-gray-900">
                    Hola, <span class="font-bold text-gray-900">{{ explode(' ', Auth::user()->name)[0] }}</span>.
                </h1>
                <div class="w-12 h-[2px] bg-orange-200 mx-auto mt-4"></div>
            </div>

            <!-- 2. Rejilla de Acciones (Esquematizada) -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-12">
                
                <!-- Card 1: Marketplace -->
                <a href="{{ route('courses.index') }}" 
                   class="animate__animated animate__fadeInUp group flex flex-col items-center text-center p-10 bg-white border border-gray-100 rounded-[2.5rem] shadow-sm transition-all duration-500 hover:shadow-2xl hover:shadow-orange-100 hover:-translate-y-2 h-72 justify-center">
                    
                    <div class="w-20 h-20 bg-orange-50 rounded-3xl flex items-center justify-center mb-6 group-hover:bg-[#ff6b00] transition-all duration-500 transform group-hover:rotate-6">
                        <svg class="w-10 h-10 text-[#ff6b00] group-hover:text-white transition-colors duration-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                        </svg>
                    </div>
                    
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Explorar Marketplace</h3>
                    <p class="text-gray-400 text-sm leading-relaxed max-w-[200px]">Encuentra nuevos cursos certificados por la UNAB.</p>
                </a>

                <!-- Card 2: Mis Cursos -->
                <a href="{{ route('courses.my_courses') }}" 
                   class="animate__animated animate__fadeInUp animate__delay-1s group flex flex-col items-center text-center p-10 bg-white border border-gray-100 rounded-[2.5rem] shadow-sm transition-all duration-500 hover:shadow-2xl hover:shadow-orange-100 hover:-translate-y-2 h-72 justify-center">
                    
                    <div class="w-20 h-20 bg-gray-50 rounded-3xl flex items-center justify-center mb-6 group-hover:bg-[#ff6b00] transition-all duration-500 transform group-hover:-rotate-6">
                        <svg class="w-10 h-10 text-gray-400 group-hover:text-white transition-colors duration-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                        </svg>
                    </div>
                    
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Mis Cursos</h3>
                    <p class="text-gray-400 text-sm leading-relaxed max-w-[200px]">Continúa tu formación y revisa tus avances.</p>
                </a>

            </div>

            <!-- 3. Status Bar (Saldo) -->
            <div class="max-w-[300px] mx-auto animate__animated animate__fadeInUp animate__delay-2s">
                <div class="bg-white border border-gray-100 rounded-2xl p-4 flex items-center justify-between shadow-sm">
                    <div class="flex items-center">
                        <div class="w-2 h-2 bg-green-400 rounded-full animate-ping mr-3"></div>
                        <span class="text-gray-400 text-xs font-bold uppercase tracking-wider">Tu Saldo</span>
                    </div>
                    <span class="text-[#ff6b00] font-black text-xl tracking-tight">
                        ${{ number_format(Auth::user()->wallet->balance ?? 0, 0) }}
                    </span>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>