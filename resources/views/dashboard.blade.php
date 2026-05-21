<x-app-layout>
    <x-slot name="header">Panel de Actividad</x-slot>

    <div class="animate__animated animate__fadeIn max-w-[1200px] mx-auto pb-20">
        
        <!-- 1. BANNER DE BIENVENIDA (Alineado con el grid principal) -->
        <div class="relative bg-[#0f1115] rounded-[2.5rem] p-12 overflow-hidden shadow-2xl mb-12">
            <div class="absolute top-0 right-0 w-64 h-64 bg-[#ff6b00] rounded-full filter blur-[100px] opacity-10"></div>
            <div class="relative z-10 flex flex-col md:flex-row justify-between items-center">
                <div class="max-w-2xl text-center md:text-left">
                    <span class="text-[#ff6b00] font-black text-[9px] uppercase tracking-[0.5em] mb-4 block">Ecosistema UNAB Plus</span>
                    <h1 class="text-5xl font-black text-white leading-tight">
                        Hola, <span class="text-[#ff6b00]">{{ explode(' ', Auth::user()->name)[0] }}</span>.
                    </h1>
                    <p class="text-white/40 mt-4 text-base font-light italic">Eleva tu perfil profesional con micro-certificaciones de alto impacto.</p>
                </div>
                <div class="hidden lg:block">
                    <div class="w-32 h-32 border-2 border-white/5 rounded-full flex items-center justify-center p-4">
                        <div class="w-full h-full border border-[#ff6b00]/30 rounded-full animate-spin-slow"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- 2. GRID PRINCIPAL (Estructura Fina) -->
        <div class="grid grid-cols-12 gap-10">
            
            <!-- COLUMNA IZQUIERDA (CONTENIDO - 8 Columnas) -->
            <div class="col-span-12 lg:col-span-8 space-y-12">
                
                <!-- Acciones Rápidas (Compactas y centradas) -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <a href="{{ route('courses.index') }}" class="group bg-white p-7 rounded-[2rem] border border-gray-100 shadow-sm transition-all duration-500 hover:shadow-xl hover:-translate-y-1">
                        <div class="flex items-center space-x-5">
                            <div class="w-14 h-14 bg-orange-50 rounded-2xl flex items-center justify-center text-[#ff6b00] group-hover:bg-[#ff6b00] group-hover:text-white transition-all">
                                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                            </div>
                            <div>
                                <h3 class="text-lg font-black text-gray-900 uppercase tracking-tighter">Marketplace</h3>
                                <p class="text-gray-400 text-xs italic">Explorar catálogo</p>
                            </div>
                        </div>
                    </a>

                    <a href="{{ route('courses.my_courses') }}" class="group bg-white p-7 rounded-[2rem] border border-gray-100 shadow-sm transition-all duration-500 hover:shadow-xl hover:-translate-y-1">
                        <div class="flex items-center space-x-5">
                            <div class="w-14 h-14 bg-gray-50 rounded-2xl flex items-center justify-center text-gray-400 group-hover:bg-gray-900 group-hover:text-white transition-all">
                                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13"></path></svg>
                            </div>
                            <div>
                                <h3 class="text-lg font-black text-gray-900 uppercase tracking-tighter">Mis Estudios</h3>
                                <p class="text-gray-400 text-xs italic">Ver progreso</p>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- SECCIÓN DE BLOGS (Tarjetas más pequeñas y finas) -->
                <div>
                    <h2 class="text-2xl font-black text-gray-900 tracking-tighter mb-8 flex items-center">
                        <span class="w-8 h-[2px] bg-[#ff6b00] mr-4"></span>
                        Artículos de Interés
                    </h2>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        @foreach($posts as $post)
                        <div class="group bg-white rounded-[2rem] overflow-hidden border border-gray-100 shadow-sm hover:shadow-xl transition-all duration-500 flex flex-col">
                            <div class="relative h-44 overflow-hidden">
                                <img src="{{ $post->image }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                                <div class="absolute inset-0 bg-gradient-to-t from-white via-transparent to-transparent opacity-90"></div>
                            </div>
                            <div class="p-8 relative -mt-8 flex-1 flex flex-col">
                                <h4 class="font-bold text-gray-900 text-lg mb-3 leading-tight group-hover:text-[#ff6b00] transition-colors line-clamp-2">{{ $post->title }}</h4>
                                <p class="text-gray-500 text-xs leading-relaxed italic mb-6 line-clamp-2">{{ $post->excerpt }}</p>
                                <button class="mt-auto text-[9px] font-black uppercase text-[#ff6b00] tracking-[0.2em] flex items-center hover:translate-x-2 transition-transform">
                                    Leer más <span class="ml-2">→</span>
                                </button>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- COLUMNA DERECHA (SIDEBAR - 4 Columnas) -->
            <div class="col-span-12 lg:col-span-4 space-y-8">
                
                <!-- Card de Stats (Alineada y pulcra) -->
                <div class="bg-white p-8 rounded-[2.5rem] border border-gray-100 shadow-sm">
                    <h3 class="text-[10px] font-black text-gray-400 uppercase tracking-[0.3em] mb-8 border-b pb-4">Actividad UNAB</h3>
                    <div class="space-y-6">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <div class="w-2 h-2 bg-[#ff6b00] rounded-full mr-3"></div>
                                <span class="text-gray-600 text-xs font-bold uppercase">Cursos</span>
                            </div>
                            <span class="text-lg font-black text-gray-900">{{ $enrollments->count() }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <div class="w-2 h-2 bg-gray-200 rounded-full mr-3"></div>
                                <span class="text-gray-600 text-xs font-bold uppercase">Saldo</span>
                            </div>
                            <span class="text-lg font-black text-[#ff6b00] tracking-tighter">${{ number_format(Auth::user()->wallet->balance ?? 0, 0) }}</span>
                        </div>
                    </div>
                </div>

                <!-- Aviso (Color bloque para balancear el negro de arriba) -->
                <div class="bg-[#ff6b00] p-9 rounded-[2.5rem] text-white shadow-xl shadow-orange-100 relative overflow-hidden group">
                    <div class="relative z-10">
                        <span class="text-[9px] font-black uppercase tracking-[0.4em] opacity-60">Noticia</span>
                        <p class="font-bold text-xl leading-snug mt-4 mb-6">Obtén descuentos exclusivos en el nuevo módulo de IA.</p>
                        <a href="#" class="text-[10px] font-black uppercase tracking-widest bg-black/10 py-2 px-4 rounded-lg inline-block">Saber más</a>
                    </div>
                    <svg class="absolute -right-10 -bottom-10 w-40 h-40 text-white/10 group-hover:scale-110 transition-transform" fill="currentColor" viewBox="0 0 20 20"><path d="M10 2a6 6 0 00-6 6v3.586l-.707.707A1 1 0 004 14h12a1 1 0 00.707-1.707L16 11.586V8a6 6 0 00-6-6z"></path></svg>
                </div>

                <!-- Top Profesores (Estilo Minimalista) -->
                <div class="bg-[#0f1115] p-8 rounded-[2.5rem] shadow-2xl">
                    <h3 class="text-[10px] font-black text-[#ff6b00] uppercase tracking-[0.3em] mb-8">Expertos Senior</h3>
                    <div class="space-y-6">
                        @foreach(['Fabian Suarez', 'Martha Ruiz', 'Carlos Peña'] as $name)
                        <div class="flex items-center group cursor-pointer">
                            <div class="w-10 h-10 bg-white/5 border border-white/10 rounded-xl flex items-center justify-center text-[#ff6b00] font-black text-xs group-hover:bg-[#ff6b00] group-hover:text-white transition-all mr-4">
                                {{ substr($name, 0, 1) }}
                            </div>
                            <div>
                                <p class="text-xs font-bold text-gray-200 group-hover:text-white transition-colors">{{ $name }}</p>
                                <p class="text-[8px] font-black text-white/20 uppercase tracking-widest">Ver Perfil</p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

            </div>
        </div>
    </div>

    <style>
        .animate-spin-slow { animation: spin 8s linear infinite; }
        @keyframes spin { from { transform: rotate(0deg); } to { transform: rotate(360deg); } }
    </style>
</x-app-layout>