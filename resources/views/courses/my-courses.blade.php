<x-app-layout>
    <x-slot name="header">Mis Cursos Inscritos</x-slot>

    <div class="animate__animated animate__fadeIn">
        <h1 class="text-4xl font-black text-gray-900 mb-8">Mis Cursos <span class="text-[#ff6b00]">UNAB</span></h1>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($enrollments as $enrollment)
                <div class="bg-white p-8 rounded-[2.5rem] border border-gray-100 shadow-sm hover:shadow-xl transition-all duration-500 group">
                    <span class="text-[10px] font-black text-[#ff6b00] uppercase tracking-widest mb-2 block">Curso Activo</span>
                    <h2 class="text-xl font-bold text-gray-900 mb-4">{{ $enrollment->course->title }}</h2>
                    
                    <!-- Barra de progreso -->
                    <div class="w-full bg-gray-100 rounded-full h-2 mb-6">
                        <div class="bg-[#ff6b00] h-2 rounded-full shadow-[0_0_10px_rgba(255,107,0,0.5)]" style="width: {{ $enrollment->progress }}%"></div>
                    </div>
                    
                    <a href="{{ route('courses.show', $enrollment->course->id) }}" class="inline-flex items-center text-sm font-bold text-gray-900 hover:text-[#ff6b00] transition-colors">
                        Continuar aprendiendo
                        <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </a>
                </div>
            @empty
                <!-- Texto con contraste corregido -->
                <div class="col-span-full py-20 text-center bg-white rounded-[3rem] border-2 border-dashed border-gray-100">
                    <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-6">
                        <svg class="w-10 h-10 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800">No tienes inscripciones activas</h3>
                    <p class="text-gray-500 mt-2 mb-8">Parece que aún no has comenzado ninguna micro-certificación.</p>
                    <a href="{{ route('courses.index') }}" class="bg-[#ff6b00] text-white px-8 py-4 rounded-2xl font-black shadow-xl shadow-orange-200 hover:scale-105 transition-all">
                        Ir al Marketplace
                    </a>
                </div>
            @endforelse
        </div>
    </div>
</x-app-layout>