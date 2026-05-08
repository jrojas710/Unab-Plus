<x-app-layout>
    <x-slot name="header">Marketplace de Expertos</x-slot>

    <div class="animate__animated animate__fadeIn">
        <!-- Filtros Estilo "Píldora" -->
        <div class="flex flex-wrap gap-2 mb-10">
            <a href="{{ route('courses.index') }}" class="px-6 py-3 rounded-full text-xs font-bold uppercase tracking-widest transition-all {{ !request('category') ? 'bg-[#ff6b00] text-white shadow-lg' : 'bg-white text-gray-400 hover:bg-gray-100' }}">Todos</a>
            @foreach($categories as $cat)
                <a href="{{ route('courses.index', ['category' => $cat->id]) }}" class="px-6 py-3 rounded-full text-xs font-bold uppercase tracking-widest transition-all {{ request('category') == $cat->id ? 'bg-[#ff6b00] text-white shadow-lg' : 'bg-white text-gray-400 hover:bg-gray-100' }}">
                    {{ $cat->name }}
                </a>
            @endforeach
        </div>

        <!-- Grid de Cursos Modernos -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($courses as $course)
                <div class="bg-white rounded-[2.5rem] border border-gray-100 overflow-hidden shadow-sm hover:shadow-2xl transition-all duration-500 group flex flex-col">
                    <div class="relative h-48 overflow-hidden">
                        <img src="{{ $course->image ?? 'https://picsum.photos/seed/unab/600/400' }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                        <div class="absolute inset-0 bg-gradient-to-t from-white via-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
                    </div>
                    <div class="p-8 flex-1 flex flex-col justify-between">
                        <div>
                            <span class="text-[10px] font-black text-[#ff6b00] uppercase tracking-widest mb-2 block">{{ $course->category->name }}</span>
                            <h3 class="text-xl font-bold text-gray-900 mb-2 leading-tight">{{ $course->title }}</h3>
                        </div>
                        <div class="mt-6 pt-6 border-t border-gray-50 flex items-center justify-between">
                            <span class="text-2xl font-black text-gray-900">${{ number_format($course->price, 0) }}</span>
                            <a href="{{ route('courses.show', $course->id) }}" class="w-12 h-12 bg-gray-50 rounded-2xl flex items-center justify-center text-gray-400 hover:bg-[#ff6b00] hover:text-white transition-all transform hover:rotate-12">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</x-app-layout>